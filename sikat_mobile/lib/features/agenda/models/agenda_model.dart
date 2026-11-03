import '../../dokumentasi/models/dokumentasi_model.dart';

class AgendaModel {
  final int id;
  final int userId;
  final String judulAgenda;
  final String tanggalMulai;
  final String tanggalSelesai;
  final int durasiHari;
  final String? waktuMulai;
  final String tipeLokasi;
  final String labelTipeLokasi;
  final int? kecamatanId;
  final String? kecamatanNama;
  final String? lokasiLuar;
  final String lokasiDisplay;
  final int? kegiatanId;
  final String? kegiatanNama;
  final int? jenisKepentinganId;
  final String? jenisKepentinganNama;
  final String status;
  final String labelStatus;
  final String? nomorSuratTugas;
  final String? deskripsi;
  final String? hasilKegiatan;
  final List<DokumentasiModel> dokumentasi;

  const AgendaModel({
    required this.id,
    required this.userId,
    required this.judulAgenda,
    required this.tanggalMulai,
    required this.tanggalSelesai,
    this.durasiHari = 1,
    this.waktuMulai,
    this.tipeLokasi = 'dalam_kabupaten',
    this.labelTipeLokasi = 'Dalam Kabupaten',
    this.kecamatanId,
    this.kecamatanNama,
    this.lokasiLuar,
    this.lokasiDisplay = '-',
    this.kegiatanId,
    this.kegiatanNama,
    this.jenisKepentinganId,
    this.jenisKepentinganNama,
    this.status = 'direncanakan',
    this.labelStatus = 'Direncanakan',
    this.nomorSuratTugas,
    this.deskripsi,
    this.hasilKegiatan,
    this.dokumentasi = const [],
  });

  factory AgendaModel.fromJson(Map<String, dynamic> json) {
    final kegiatanMap = json['kegiatan'] as Map<String, dynamic>?;
    final jkMap = json['jenis_kepentingan'] as Map<String, dynamic>?;
    final kecMap = json['kecamatan'] as Map<String, dynamic>?;
    final rawDok = json['dokumentasi'] as List?;

    final sudahLapor = json['sudah_lapor'] == true;
    final rawStatus = json['status']?.toString() ?? (sudahLapor ? 'selesai' : 'direncanakan');
    final rawLabelStatus = json['label_status']?.toString() ??
        (rawStatus == 'selesai' ? 'Selesai' : 'Direncanakan');

    return AgendaModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      userId: (json['user_id'] as num?)?.toInt() ?? 0,
      judulAgenda: (json['judul_agenda'] ??
              kegiatanMap?['nama_kegiatan'] ??
              kegiatanMap?['nama'] ??
              json['keterangan'])
          ?.toString() ??
          'Agenda Kegiatan',
      tanggalMulai: json['tanggal_mulai']?.toString() ?? '',
      tanggalSelesai: json['tanggal_selesai']?.toString() ?? '',
      durasiHari: (json['durasi_hari'] as num?)?.toInt() ?? 1,
      waktuMulai: json['waktu_mulai']?.toString(),
      tipeLokasi: json['tipe_lokasi']?.toString() ?? 'dalam_kabupaten',
      labelTipeLokasi: json['label_tipe_lokasi']?.toString() ?? 'Dalam Kabupaten',
      kecamatanId: (json['kecamatan_id'] as num?)?.toInt(),
      kecamatanNama: (kecMap?['nama_kecamatan'] ?? kecMap?['nama'])?.toString(),
      lokasiLuar: (json['lokasi_luar'] ?? json['tujuan_lain'])?.toString(),
      lokasiDisplay: (json['lokasi_display'] ??
              json['tujuan_label'] ??
              kecMap?['nama_kecamatan'] ??
              kecMap?['nama'])
          ?.toString() ??
          '-',
      kegiatanId: (json['kegiatan_id'] ?? kegiatanMap?['id'] as num?)?.toInt(),
      kegiatanNama: (kegiatanMap?['nama_kegiatan'] ?? kegiatanMap?['nama'])?.toString(),
      jenisKepentinganId: (json['jenis_kepentingan_id'] ?? jkMap?['id'] as num?)?.toInt(),
      jenisKepentinganNama: jkMap?['nama']?.toString(),
      status: rawStatus,
      labelStatus: rawLabelStatus,
      nomorSuratTugas: (json['nomor_surat_tugas'] ?? json['no_surat_tugas'])?.toString(),
      deskripsi: (json['deskripsi'] ?? json['keterangan'])?.toString(),
      hasilKegiatan: (json['hasil_kegiatan'] ?? json['laporan'])?.toString(),
      dokumentasi: rawDok
              ?.whereType<Map<String, dynamic>>()
              .map(DokumentasiModel.fromJson)
              .toList() ??
          const [],
    );
  }
}
