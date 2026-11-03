import 'package:dio/dio.dart';
import '../../../core/constants/api_endpoints.dart';
import '../../../core/network/api_client.dart';
import '../../agenda/models/agenda_model.dart';
import '../../cuti/models/cuti_model.dart';
import '../../disposisi/models/disposisi_model.dart';
import '../../notifikasi/models/notifikasi_model.dart';
import '../../spj/models/spj_model.dart';
import '../../sppd/models/sppd_model.dart';
import '../../surat/models/surat_model.dart';

class DashboardSummary {
  final int agendaHariIni;
  final int agendaMendatang;
  final int agendaSelesai;
  final int cutiAktif;
  final int notifikasiBelumDibaca;
  final int sppdBerjalan;
  final int spjBerjalan;
  final int disposisiAktif;
  final List<AgendaModel> agendaTerdekat;

  const DashboardSummary({
    required this.agendaHariIni,
    required this.agendaMendatang,
    required this.agendaSelesai,
    required this.cutiAktif,
    required this.notifikasiBelumDibaca,
    required this.sppdBerjalan,
    required this.spjBerjalan,
    required this.disposisiAktif,
    required this.agendaTerdekat,
  });

  factory DashboardSummary.fromJson(Map<String, dynamic> json) {
    final ringkasan = (json['ringkasan'] as Map<String, dynamic>?) ?? {};
    final list = (json['agenda_terdekat'] as List<dynamic>?) ?? [];
    return DashboardSummary(
      agendaHariIni: (ringkasan['agenda_hari_ini'] as num?)?.toInt() ?? 0,
      agendaMendatang: (ringkasan['agenda_mendatang'] as num?)?.toInt() ?? 0,
      agendaSelesai: (ringkasan['agenda_selesai'] as num?)?.toInt() ?? 0,
      cutiAktif: (ringkasan['cuti_aktif'] as num?)?.toInt() ?? 0,
      notifikasiBelumDibaca: (ringkasan['notifikasi_belum_dibaca'] as num?)?.toInt() ?? 0,
      sppdBerjalan: (ringkasan['sppd_berjalan'] as num?)?.toInt() ?? 0,
      spjBerjalan: (ringkasan['spj_berjalan'] as num?)?.toInt() ?? 0,
      disposisiAktif: (ringkasan['disposisi_aktif'] as num?)?.toInt() ?? 0,
      agendaTerdekat: list
          .whereType<Map<String, dynamic>>()
          .map(AgendaModel.fromJson)
          .toList(),
    );
  }
}

class SikatDataRepository {
  final ApiClient apiClient;

  SikatDataRepository({required this.apiClient});

  Future<DashboardSummary> fetchDashboard() async {
    final json = await apiClient.get(ApiEndpoints.dashboard);
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return DashboardSummary.fromJson(data);
  }

  Future<Map<String, dynamic>> fetchMasterOptions() async {
    final json = await apiClient.get(ApiEndpoints.masterOptions);
    return (json['data'] as Map<String, dynamic>?) ?? {};
  }

  Future<List<Map<String, dynamic>>> fetchKalenderEvents({
    String? start,
    String? end,
  }) async {
    final query = <String, dynamic>{};
    if (start != null) query['start'] = start;
    if (end != null) query['end'] = end;

    final json = await apiClient.get(ApiEndpoints.kalenderEvents, queryParameters: query);
    final list = (json['data'] as List<dynamic>?) ?? [];
    return list.whereType<Map<String, dynamic>>().toList();
  }

  Future<List<CutiModel>> fetchCutiSaya({String? tahun, String? jenisCuti}) async {
    final query = <String, dynamic>{};
    if (tahun != null && tahun.isNotEmpty) query['tahun'] = tahun;
    if (jenisCuti != null && jenisCuti.isNotEmpty) query['jenis_cuti'] = jenisCuti;

    final json = await apiClient.get(ApiEndpoints.cutiSaya, queryParameters: query);
    final list = (json['data'] as List<dynamic>?) ?? [];
    return list.whereType<Map<String, dynamic>>().map(CutiModel.fromJson).toList();
  }

  Future<List<NotifikasiModel>> fetchNotifikasi({bool unreadOnly = false}) async {
    final json = await apiClient.get(
      ApiEndpoints.notifikasi,
      queryParameters: {'unread_only': unreadOnly ? '1' : '0'},
    );
    final list = (json['data'] as List<dynamic>?) ?? [];
    return list.whereType<Map<String, dynamic>>().map(NotifikasiModel.fromJson).toList();
  }

  Future<void> markNotifikasiDibaca(String id) async {
    await apiClient.patch(ApiEndpoints.notifikasiDibaca(id));
  }

  Future<void> markSemuaNotifikasiDibaca() async {
    await apiClient.patch(ApiEndpoints.notifikasiDibacaSemua);
  }

  Future<List<SppdModel>> fetchSppdList({String? status}) async {
    final query = <String, dynamic>{};
    if (status != null && status.isNotEmpty) query['status'] = status;

    final json = await apiClient.get(ApiEndpoints.sppd, queryParameters: query);
    final list = (json['data'] as List<dynamic>?) ?? [];
    return list.whereType<Map<String, dynamic>>().map(SppdModel.fromJson).toList();
  }

  Future<SppdModel> fetchSppdDetail(int id) async {
    final json = await apiClient.get(ApiEndpoints.sppdDetail(id));
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return SppdModel.fromJson(data);
  }

  Future<SppdModel> submitSppd(int id) async {
    final json = await apiClient.post(ApiEndpoints.sppdSubmit(id));
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return SppdModel.fromJson(data);
  }

  Future<List<SpjModel>> fetchSpjList({String? status}) async {
    final query = <String, dynamic>{};
    if (status != null && status.isNotEmpty) query['status'] = status;

    final json = await apiClient.get(ApiEndpoints.spj, queryParameters: query);
    final list = (json['data'] as List<dynamic>?) ?? [];
    return list.whereType<Map<String, dynamic>>().map(SpjModel.fromJson).toList();
  }

  Future<SpjModel> fetchSpjDetail(int id) async {
    final json = await apiClient.get(ApiEndpoints.spjDetail(id));
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return SpjModel.fromJson(data);
  }

  Future<void> uploadSpjDokumen({
    required int spjId,
    required int dokId,
    required String filePath,
    required String fileName,
  }) async {
    final formData = FormData.fromMap({
      'file': await MultipartFile.fromFile(filePath, filename: fileName),
    });
    await apiClient.postMultipart(
      ApiEndpoints.spjDokumen(spjId, dokId),
      formData: formData,
    );
  }

  Future<List<SuratModel>> fetchSuratList({String? jenis, String? status}) async {
    final query = <String, dynamic>{};
    if (jenis != null && jenis.isNotEmpty) query['jenis'] = jenis;
    if (status != null && status.isNotEmpty) query['status'] = status;

    final json = await apiClient.get(ApiEndpoints.surat, queryParameters: query);
    final list = (json['data'] as List<dynamic>?) ?? [];
    return list.whereType<Map<String, dynamic>>().map(SuratModel.fromJson).toList();
  }

  Future<List<DisposisiModel>> fetchDisposisiSaya({String? status}) async {
    final query = <String, dynamic>{};
    if (status != null && status.isNotEmpty) query['status'] = status;

    final json = await apiClient.get(ApiEndpoints.disposisiSaya, queryParameters: query);
    final list = (json['data'] as List<dynamic>?) ?? [];
    return list.whereType<Map<String, dynamic>>().map(DisposisiModel.fromJson).toList();
  }

  Future<DisposisiModel> updateDisposisiStatus(int id, String status) async {
    final json = await apiClient.patch(
      ApiEndpoints.disposisiStatus(id),
      data: {'status': status},
    );
    final data = (json['data'] as Map<String, dynamic>?) ?? {};
    return DisposisiModel.fromJson(data);
  }
}
