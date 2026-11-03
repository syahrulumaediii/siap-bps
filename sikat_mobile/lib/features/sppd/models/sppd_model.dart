class SppdBiayaItem {
  final int id;
  final String jenisBiaya;
  final double volume;
  final String? satuan;
  final double tarif;
  final double jumlah;
  final String? keterangan;

  const SppdBiayaItem({
    required this.id,
    required this.jenisBiaya,
    required this.volume,
    this.satuan,
    required this.tarif,
    required this.jumlah,
    this.keterangan,
  });

  factory SppdBiayaItem.fromJson(Map<String, dynamic> json) {
    return SppdBiayaItem(
      id: (json['id'] as num?)?.toInt() ?? 0,
      jenisBiaya: json['jenis_biaya']?.toString() ?? 'Biaya',
      volume: (json['volume'] as num?)?.toDouble() ?? 1,
      satuan: json['satuan']?.toString(),
      tarif: (json['tarif'] as num?)?.toDouble() ?? 0,
      jumlah: (json['jumlah'] as num?)?.toDouble() ?? 0,
      keterangan: json['keterangan']?.toString(),
    );
  }
}

class SppdModel {
  final int id;
  final int agendaId;
  final String nomorSppd;
  final String? nomorSuratTugas;
  final String kotaAsal;
  final String kotaTujuan;
  final String tanggalBerangkat;
  final String tanggalKembali;
  final int durasiHari;
  final String maksudPerjalanan;
  final String status;
  final String labelStatus;
  final double totalBiaya;
  final String? totalBiayaFormatted;
  final List<SppdBiayaItem> biaya;

  const SppdModel({
    required this.id,
    required this.agendaId,
    required this.nomorSppd,
    this.nomorSuratTugas,
    required this.kotaAsal,
    required this.kotaTujuan,
    required this.tanggalBerangkat,
    required this.tanggalKembali,
    this.durasiHari = 1,
    required this.maksudPerjalanan,
    required this.status,
    required this.labelStatus,
    required this.totalBiaya,
    this.totalBiayaFormatted,
    this.biaya = const [],
  });

  factory SppdModel.fromJson(Map<String, dynamic> json) {
    final rawBiaya = json['biaya'] as List?;
    return SppdModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      agendaId: (json['agenda_id'] as num?)?.toInt() ?? 0,
      nomorSppd: json['nomor_sppd']?.toString() ?? 'Draft SPPD',
      nomorSuratTugas: json['nomor_surat_tugas']?.toString(),
      kotaAsal: json['kota_asal']?.toString() ?? 'Sumber',
      kotaTujuan: json['kota_tujuan']?.toString() ?? '-',
      tanggalBerangkat: json['tanggal_berangkat']?.toString() ?? '',
      tanggalKembali: json['tanggal_kembali']?.toString() ?? '',
      durasiHari: (json['durasi_hari'] as num?)?.toInt() ?? 1,
      maksudPerjalanan: json['maksud_perjalanan']?.toString() ?? '',
      status: json['status']?.toString() ?? 'draft',
      labelStatus: (json['label_status'] ?? json['status_label'])?.toString() ?? 'Draft',
      totalBiaya: (json['total_biaya'] as num?)?.toDouble() ?? 0,
      totalBiayaFormatted: json['total_biaya_formatted']?.toString(),
      biaya: rawBiaya
              ?.whereType<Map<String, dynamic>>()
              .map(SppdBiayaItem.fromJson)
              .toList() ??
          const [],
    );
  }
}
