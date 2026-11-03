class DisposisiModel {
  final int id;
  final int suratId;
  final String? nomorSurat;
  final String? perihalSurat;
  final String? dariNama;
  final String? kepadaNama;
  final String instruksi;
  final String? batasWaktu;
  final String status;

  const DisposisiModel({
    required this.id,
    required this.suratId,
    this.nomorSurat,
    this.perihalSurat,
    this.dariNama,
    this.kepadaNama,
    required this.instruksi,
    this.batasWaktu,
    required this.status,
  });

  factory DisposisiModel.fromJson(Map<String, dynamic> json) {
    final surat = json['surat'] as Map<String, dynamic>?;
    final dari = json['dari'] as Map<String, dynamic>?;
    final kepada = json['kepada'] as Map<String, dynamic>?;

    return DisposisiModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      suratId: (json['surat_id'] as num?)?.toInt() ?? 0,
      nomorSurat: surat?['nomor_surat']?.toString(),
      perihalSurat: surat?['perihal']?.toString(),
      dariNama: dari?['nama']?.toString(),
      kepadaNama: kepada?['nama']?.toString(),
      instruksi: json['instruksi']?.toString() ?? '',
      batasWaktu: json['batas_waktu']?.toString(),
      status: json['status']?.toString() ?? 'baru',
    );
  }
}
