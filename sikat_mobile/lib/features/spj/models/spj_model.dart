class SpjDokumenItem {
  final int id;
  final String jenisDokumen;
  final String? namaFile;
  final String? ukuranFormatted;
  final bool isRequired;
  final bool isUploaded;

  const SpjDokumenItem({
    required this.id,
    required this.jenisDokumen,
    this.namaFile,
    this.ukuranFormatted,
    this.isRequired = true,
    this.isUploaded = false,
  });

  factory SpjDokumenItem.fromJson(Map<String, dynamic> json) {
    return SpjDokumenItem(
      id: (json['id'] as num?)?.toInt() ?? 0,
      jenisDokumen: json['jenis_dokumen']?.toString() ?? 'Dokumen',
      namaFile: json['nama_file']?.toString(),
      ukuranFormatted: json['ukuran_formatted']?.toString(),
      isRequired: json['is_required'] == true,
      isUploaded: json['is_uploaded'] == true,
    );
  }
}

class SpjHistoryItem {
  final int id;
  final String status;
  final String? catatan;
  final String? diprosesOlehNama;
  final String? processedAt;

  const SpjHistoryItem({
    required this.id,
    required this.status,
    this.catatan,
    this.diprosesOlehNama,
    this.processedAt,
  });

  factory SpjHistoryItem.fromJson(Map<String, dynamic> json) {
    return SpjHistoryItem(
      id: (json['id'] as num?)?.toInt() ?? 0,
      status: json['status']?.toString() ?? '',
      catatan: json['catatan']?.toString(),
      diprosesOlehNama: json['diproses_oleh']?.toString() ?? 'Sistem',
      processedAt: (json['processed_at_label'] ?? json['processed_at'])?.toString(),
    );
  }
}

class SpjModel {
  final int id;
  final int? sppdId;
  final int agendaId;
  final String nomorSpj;
  final String jenisSpj;
  final double totalDiajukan;
  final String? totalDiajukanFormatted;
  final double? totalDisetujui;
  final String? totalDisetujuiFormatted;
  final String status;
  final String labelStatus;
  final String? tanggalPengajuan;
  final String? tanggalPencairan;
  final List<SpjDokumenItem> dokumen;
  final List<SpjHistoryItem> histories;

  const SpjModel({
    required this.id,
    this.sppdId,
    required this.agendaId,
    required this.nomorSpj,
    required this.jenisSpj,
    required this.totalDiajukan,
    this.totalDiajukanFormatted,
    this.totalDisetujui,
    this.totalDisetujuiFormatted,
    required this.status,
    required this.labelStatus,
    this.tanggalPengajuan,
    this.tanggalPencairan,
    this.dokumen = const [],
    this.histories = const [],
  });

  factory SpjModel.fromJson(Map<String, dynamic> json) {
    final rawDok = json['dokumen'] as List?;
    final rawHist = json['histories'] as List?;

    return SpjModel(
      id: (json['id'] as num?)?.toInt() ?? 0,
      sppdId: (json['sppd_id'] as num?)?.toInt(),
      agendaId: (json['agenda_id'] as num?)?.toInt() ?? 0,
      nomorSpj: json['nomor_spj']?.toString() ?? 'Draft SPJ',
      jenisSpj: json['jenis_spj']?.toString() ?? 'Perjalanan Dinas',
      totalDiajukan: (json['total_diajukan'] as num?)?.toDouble() ?? 0,
      totalDiajukanFormatted: json['total_diajukan_formatted']?.toString(),
      totalDisetujui: (json['total_disetujui'] as num?)?.toDouble(),
      totalDisetujuiFormatted: json['total_disetujui_formatted']?.toString(),
      status: json['status']?.toString() ?? 'draft',
      labelStatus: (json['label_status'] ?? json['status_label'])?.toString() ?? 'Draft',
      tanggalPengajuan: json['tanggal_pengajuan']?.toString(),
      tanggalPencairan: json['tanggal_pencairan']?.toString(),
      dokumen: rawDok
              ?.whereType<Map<String, dynamic>>()
              .map(SpjDokumenItem.fromJson)
              .toList() ??
          const [],
      histories: rawHist
              ?.whereType<Map<String, dynamic>>()
              .map(SpjHistoryItem.fromJson)
              .toList() ??
          const [],
    );
  }
}
