class CutiModel {
  final int id;
  final int userId;
  final String jenisCuti;
  final String labelJenisCuti;
  final String tanggalMulai;
  final String tanggalSelesai;
  final int jumlahHari;
  final String? keterangan;

  const CutiModel({
    required this.id,
    required this.userId,
    required this.jenisCuti,
    required this.labelJenisCuti,
    required this.tanggalMulai,
    required this.tanggalSelesai,
    required this.jumlahHari,
    this.keterangan,
  });

  factory CutiModel.fromJson(Map<String, dynamic> json) {
    final jc = json['jenis_cuti']?.toString() ?? 'Cuti';
    return CutiModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      userId: (json['user_id'] as num?)?.toInt() ?? 0,
      jenisCuti: jc,
      labelJenisCuti: json['label_jenis_cuti']?.toString() ?? jc,
      tanggalMulai: json['tanggal_mulai']?.toString() ?? '',
      tanggalSelesai: json['tanggal_selesai']?.toString() ?? '',
      jumlahHari: ((json['jumlah_hari'] ?? json['durasi_hari']) as num?)?.toInt() ?? 1,
      keterangan: json['keterangan']?.toString(),
    );
  }
}
