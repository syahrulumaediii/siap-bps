import 'dart:convert';
import 'dart:typed_data';
import 'package:dio/dio.dart';
import 'package:flutter/material.dart';
import 'package:flutter_test/flutter_test.dart';
import 'package:provider/provider.dart';
import 'package:sikat_mobile/core/network/api_client.dart';
import 'package:sikat_mobile/core/storage/token_storage.dart';
import 'package:sikat_mobile/core/theme/app_theme.dart';
import 'package:sikat_mobile/features/agenda/providers/agenda_provider.dart';
import 'package:sikat_mobile/features/agenda/repositories/agenda_repository.dart';
import 'package:sikat_mobile/features/agenda/screens/agenda_form_screen.dart';
import 'package:sikat_mobile/features/agenda/screens/agenda_list_screen.dart';
import 'package:sikat_mobile/features/auth/providers/auth_provider.dart';
import 'package:sikat_mobile/features/auth/repositories/auth_repository.dart';
import 'package:sikat_mobile/features/auth/screens/login_screen.dart';
import 'package:sikat_mobile/features/dashboard/repositories/sikat_data_repository.dart';

typedef MockHandler = ResponseBody Function(RequestOptions options);

class FakeHttpClientAdapter implements HttpClientAdapter {
  final MockHandler handler;
  final List<RequestOptions> recordedRequests = [];

  FakeHttpClientAdapter(this.handler);

  @override
  Future<ResponseBody> fetch(
    RequestOptions options,
    Stream<Uint8List>? requestStream,
    Future<void>? cancelFuture,
  ) async {
    recordedRequests.add(options);
    return handler(options);
  }

  @override
  void close({bool force = false}) {}
}

ResponseBody jsonResponse(Map<String, dynamic> body, {int statusCode = 200}) {
  return ResponseBody.fromString(
    jsonEncode(body),
    statusCode,
    headers: {
      Headers.contentTypeHeader: [Headers.jsonContentType],
    },
  );
}

void main() {
  group('Tahap 16 - Flutter Mobile Tests', () {
    test('1. Penyimpanan dan penghapusan token bekerja aman tanpa menyimpan password', () async {
      final storage = InMemoryTokenStorage();
      expect(await storage.hasToken(), isFalse);
      expect(await storage.readToken(), isNull);

      await storage.saveToken('sanctum-secret-token-123');
      expect(await storage.hasToken(), isTrue);
      expect(await storage.readToken(), equals('sanctum-secret-token-123'));

      await storage.deleteToken();
      expect(await storage.hasToken(), isFalse);
      expect(await storage.readToken(), isNull);
    });

    test('2. Unit test AuthRepository login menyimpan token & logout menghapus token', () async {
      final storage = InMemoryTokenStorage();
      final dio = Dio(BaseOptions(baseUrl: 'http://localhost/api/v1'));
      dio.httpClientAdapter = FakeHttpClientAdapter((options) {
        if (options.path == '/login' && options.method == 'POST') {
          return jsonResponse({
            'success': true,
            'message': 'Berhasil masuk.',
            'data': {
              'token': 'token-pegawai-001',
              'user': {
                'id': 10,
                'nip': '199001012020121001',
                'nama': 'Budi Santoso',
                'role': 'pegawai',
              },
            },
          });
        }
        if (options.path == '/logout' && options.method == 'POST') {
          return jsonResponse({
            'success': true,
            'message': 'Berhasil keluar.',
          });
        }
        return jsonResponse({'message': 'Not Found'}, statusCode: 404);
      });

      final apiClient = ApiClient(tokenStorage: storage, dio: dio);
      final repo = AuthRepository(apiClient: apiClient, tokenStorage: storage);

      final result = await repo.login(
        nip: '199001012020121001',
        password: 'password123',
      );

      expect(result.token, equals('token-pegawai-001'));
      expect(result.user.nip, equals('199001012020121001'));
      expect(result.user.nama, equals('Budi Santoso'));
      expect(await storage.readToken(), equals('token-pegawai-001'));

      await repo.logout();
      expect(await storage.readToken(), isNull);
    });

    test('3. Penanganan respons 401 menghapus token dan mereset status autentikasi', () async {
      final storage = InMemoryTokenStorage();
      await storage.saveToken('expired-token-999');

      bool unauthorizedCallbackCalled = false;
      final dio = Dio(BaseOptions(baseUrl: 'http://localhost/api/v1'));
      dio.httpClientAdapter = FakeHttpClientAdapter((options) {
        return jsonResponse(
          {
            'success': false,
            'message': 'Sesi Anda telah berakhir atau tidak valid. Silakan masuk kembali.',
          },
          statusCode: 401,
        );
      });

      late AuthProvider authProvider;
      final apiClient = ApiClient(
        tokenStorage: storage,
        dio: dio,
        onUnauthorized: () {
          unauthorizedCallbackCalled = true;
          authProvider.handleUnauthorized();
        },
      );

      final authRepo = AuthRepository(apiClient: apiClient, tokenStorage: storage);
      authProvider = AuthProvider(authRepository: authRepo);

      try {
        await apiClient.get('/agenda');
      } catch (_) {}

      expect(await storage.hasToken(), isFalse);
      expect(unauthorizedCallbackCalled, isTrue);
      expect(authProvider.isAuthenticated, isFalse);
      expect(
        authProvider.errorMessage,
        contains('Sesi Anda telah berakhir'),
      );
    });

    testWidgets('4. Widget test halaman login & tampilan error validasi Bahasa Indonesia', (tester) async {
      final storage = InMemoryTokenStorage();
      final dio = Dio(BaseOptions(baseUrl: 'http://localhost/api/v1'));
      dio.httpClientAdapter = FakeHttpClientAdapter((options) {
        return jsonResponse(
          {
            'success': false,
            'message': 'Data yang dikirimkan tidak valid.',
            'errors': {
              'nip': ['NIP atau kata sandi yang Anda masukkan tidak sesuai.'],
            },
          },
          statusCode: 422,
        );
      });

      final apiClient = ApiClient(tokenStorage: storage, dio: dio);
      final authRepo = AuthRepository(apiClient: apiClient, tokenStorage: storage);
      final authProvider = AuthProvider(authRepository: authRepo);

      await tester.pumpWidget(
        ChangeNotifierProvider<AuthProvider>.value(
          value: authProvider,
          child: MaterialApp(
            theme: AppTheme.lightTheme(),
            home: const LoginScreen(),
          ),
        ),
      );

      expect(find.text('SiKAT Mobile'), findsOneWidget);
      expect(find.byKey(const Key('nip_input')), findsOneWidget);
      expect(find.byKey(const Key('password_input')), findsOneWidget);

      // Submit empty form first -> client-side validation message
      await tester.tap(find.byKey(const Key('login_submit_button')));
      await tester.pump();
      expect(find.text('NIP wajib diisi.'), findsOneWidget);

      // Fill inputs & submit -> 422 validation error from server
      await tester.enterText(find.byKey(const Key('nip_input')), '199001012020121001');
      await tester.enterText(find.byKey(const Key('password_input')), 'salah123');
      await tester.tap(find.byKey(const Key('login_submit_button')));
      await tester.pumpAndSettle();

      expect(find.byKey(const Key('login_error_banner')), findsOneWidget);
      expect(
        find.text('NIP atau kata sandi yang Anda masukkan tidak sesuai.'),
        findsOneWidget,
      );
    });

    testWidgets('5. Widget test daftar agenda & verifikasi hanya mengambil data dari API pengguna login', (tester) async {
      final storage = InMemoryTokenStorage();
      await storage.saveToken('active-user-token-777');

      final adapter = FakeHttpClientAdapter((options) {
        if (options.path == '/agenda' && options.method == 'GET') {
          return jsonResponse({
            'success': true,
            'message': 'Daftar agenda berhasil diambil.',
            'data': [
              {
                'id': 101,
                'user_id': 10,
                'judul_agenda': 'Supervisi Lapangan Susenas',
                'tanggal_mulai': '2026-06-10',
                'tanggal_selesai': '2026-06-12',
                'durasi_hari': 3,
                'tipe_lokasi': 'dalam_kabupaten',
                'label_tipe_lokasi': 'Dalam Kabupaten',
                'lokasi_display': 'Kec. Sumber',
                'status': 'direncanakan',
                'label_status': 'Direncanakan',
                'kegiatan': {'id': 1, 'nama_kegiatan': 'Susenas Maret'},
              },
              {
                'id': 102,
                'user_id': 10,
                'judul_agenda': 'Koordinasi sakernas Provinsi',
                'tanggal_mulai': '2026-06-18',
                'tanggal_selesai': '2026-06-19',
                'durasi_hari': 2,
                'tipe_lokasi': 'luar_kabupaten',
                'label_tipe_lokasi': 'Luar Kabupaten',
                'lokasi_display': 'Kota Bandung',
                'status': 'selesai',
                'label_status': 'Selesai',
                'kegiatan': {'id': 2, 'nama_kegiatan': 'Sakernas'},
              },
            ],
            'meta': {
              'current_page': 1,
              'last_page': 1,
              'per_page': 15,
              'total': 2,
            },
          });
        }
        return jsonResponse({'data': {}});
      });

      final dio = Dio(BaseOptions(baseUrl: 'http://localhost/api/v1'));
      dio.httpClientAdapter = adapter;

      final apiClient = ApiClient(tokenStorage: storage, dio: dio);
      final agendaRepo = AgendaRepository(apiClient: apiClient);
      final agendaProvider = AgendaProvider(agendaRepository: agendaRepo);
      final sikatDataRepo = SikatDataRepository(apiClient: apiClient);

      await tester.pumpWidget(
        MultiProvider(
          providers: [
            ChangeNotifierProvider<AgendaProvider>.value(value: agendaProvider),
            Provider<SikatDataRepository>.value(value: sikatDataRepo),
          ],
          child: MaterialApp(
            theme: AppTheme.lightTheme(),
            home: const AgendaListScreen(),
          ),
        ),
      );

      await tester.pumpAndSettle();

      // Verify Bearer token of the logged-in user was sent in the request header
      expect(adapter.recordedRequests, isNotEmpty);
      final agendaReq = adapter.recordedRequests.firstWhere((r) => r.path == '/agenda');
      expect(
        agendaReq.headers['Authorization'],
        equals('Bearer active-user-token-777'),
      );

      // Verify both agenda items belonging to the logged-in user are rendered
      expect(find.text('Supervisi Lapangan Susenas'), findsOneWidget);
      expect(find.text('Koordinasi sakernas Provinsi'), findsOneWidget);
      expect(find.text('Lokasi: Kec. Sumber'), findsOneWidget);
      expect(find.text('Lokasi: Kota Bandung'), findsOneWidget);
    });

    testWidgets('6. Widget test form agenda menampilkan error validasi bentrok jadwal / cuti dari API', (tester) async {
      final storage = InMemoryTokenStorage();
      await storage.saveToken('active-user-token-777');

      final dio = Dio(BaseOptions(baseUrl: 'http://localhost/api/v1'));
      dio.httpClientAdapter = FakeHttpClientAdapter((options) {
        if (options.path == '/master/options') {
          return jsonResponse({'success': true, 'data': {}});
        }
        if (options.path == '/agenda' && options.method == 'POST') {
          return jsonResponse(
            {
              'success': false,
              'message': 'Data yang dikirimkan tidak valid.',
              'errors': {
                'tanggal_mulai': [
                  'Tanggal agenda bentrok dengan jadwal cuti aktif Anda.',
                ],
              },
            },
            statusCode: 422,
          );
        }
        return jsonResponse({'data': {}});
      });

      final apiClient = ApiClient(tokenStorage: storage, dio: dio);
      final agendaRepo = AgendaRepository(apiClient: apiClient);
      final agendaProvider = AgendaProvider(agendaRepository: agendaRepo);
      final sikatDataRepo = SikatDataRepository(apiClient: apiClient);

      await tester.pumpWidget(
        MultiProvider(
          providers: [
            ChangeNotifierProvider<AgendaProvider>.value(value: agendaProvider),
            Provider<SikatDataRepository>.value(value: sikatDataRepo),
          ],
          child: MaterialApp(
            theme: AppTheme.lightTheme(),
            home: const AgendaFormScreen(),
          ),
        ),
      );

      await tester.pumpAndSettle();

      await tester.enterText(
        find.byKey(const Key('judul_agenda_input')),
        'Agenda Bentrok Cuti',
      );
      await tester.ensureVisible(find.byKey(const Key('save_agenda_button')));
      await tester.pumpAndSettle();
      await tester.tap(find.byKey(const Key('save_agenda_button')));
      await tester.pumpAndSettle();

      expect(find.byKey(const Key('agenda_form_error_banner')), findsOneWidget);
      expect(
        find.text('Tanggal agenda bentrok dengan jadwal cuti aktif Anda.'),
        findsOneWidget,
      );
    });
  });
}
