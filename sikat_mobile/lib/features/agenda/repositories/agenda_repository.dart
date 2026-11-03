import 'package:dio/dio.dart';
import '../../../core/constants/api_endpoints.dart';
import '../../../core/network/api_client.dart';
import '../../dokumentasi/models/dokumentasi_model.dart';
import '../models/agenda_model.dart';

class PaginatedAgendas {
  final List<AgendaModel> items;
  final int currentPage;
  final int lastPage;
  final int total;

  const PaginatedAgendas({
    required this.items,
    required this.currentPage,
    required this.lastPage,
    required this.total,
  });
}

class AgendaRepository {
  final ApiClient apiClient;

  AgendaRepository({required this.apiClient});

  Future<PaginatedAgendas> fetchAgendas({
    int page = 1,
    String? status,
    String? tipeLokasi,
    String? tanggalMulai,
    String? tanggalSelesai,
  }) async {
    final query = <String, dynamic>{
      'page': page,
      'per_page': 15,
    };
    if (status != null && status.isNotEmpty) query['status'] = status;
    if (tipeLokasi != null && tipeLokasi.isNotEmpty) query['tipe_lokasi'] = tipeLokasi;
    if (tanggalMulai != null && tanggalMulai.isNotEmpty) query['tanggal_mulai'] = tanggalMulai;
    if (tanggalSelesai != null && tanggalSelesai.isNotEmpty) query['tanggal_selesai'] = tanggalSelesai;

    final json = await apiClient.get(
      ApiEndpoints.agenda,
      queryParameters: query,
    );

    final rawList = (json['data'] as List<dynamic>?) ?? [];
    final items = rawList
        .whereType<Map<String, dynamic>>()
        .map(AgendaModel.fromJson)
        .toList();

    final meta = (json['meta'] as Map<String, dynamic>?) ?? {};
    return PaginatedAgendas(
      items: items,
      currentPage: (meta['current_page'] as num?)?.toInt() ?? 1,
      lastPage: (meta['last_page'] as num?)?.toInt() ?? 1,
      total: (meta['total'] as num?)?.toInt() ?? items.length,
    );
  }

  Future<AgendaModel> fetchAgendaDetail(int id) async {
    final json = await apiClient.get(ApiEndpoints.agendaDetail(id));
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return AgendaModel.fromJson(data);
  }

  Future<AgendaModel> createAgenda(Map<String, dynamic> payload) async {
    final json = await apiClient.post(ApiEndpoints.agenda, data: payload);
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return AgendaModel.fromJson(data);
  }

  Future<AgendaModel> updateAgenda(int id, Map<String, dynamic> payload) async {
    final json = await apiClient.put(ApiEndpoints.agendaDetail(id), data: payload);
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return AgendaModel.fromJson(data);
  }

  Future<void> deleteAgenda(int id) async {
    await apiClient.delete(ApiEndpoints.agendaDetail(id));
  }

  Future<List<DokumentasiModel>> uploadDokumentasi({
    required int agendaId,
    required String filePath,
    required String fileName,
  }) async {
    final formData = FormData.fromMap({
      'files[]': [await MultipartFile.fromFile(filePath, filename: fileName)],
    });
    final json = await apiClient.postMultipart(
      ApiEndpoints.agendaDokumentasi(agendaId),
      formData: formData,
    );
    final rawList = (json['data'] as List<dynamic>?) ?? [];
    return rawList
        .whereType<Map<String, dynamic>>()
        .map(DokumentasiModel.fromJson)
        .toList();
  }

  Future<void> deleteDokumentasi(int agendaId, int dokId) async {
    await apiClient.delete(ApiEndpoints.agendaDokumentasiDelete(agendaId, dokId));
  }
}
