import 'package:file_picker/file_picker.dart';
import 'package:flutter/material.dart';
import 'package:image_picker/image_picker.dart';
import 'package:provider/provider.dart';
import '../../../core/utils/formatters.dart';
import '../../../shared/widgets/status_badge.dart';
import '../models/agenda_model.dart';
import '../providers/agenda_provider.dart';
import 'agenda_form_screen.dart';

class AgendaDetailScreen extends StatefulWidget {
  final AgendaModel initialAgenda;

  const AgendaDetailScreen({
    super.key,
    required this.initialAgenda,
  });

  @override
  State<AgendaDetailScreen> createState() => _AgendaDetailScreenState();
}

class _AgendaDetailScreenState extends State<AgendaDetailScreen> {
  late AgendaModel _agenda;
  bool _uploading = false;

  @override
  void initState() {
    super.initState();
    _agenda = widget.initialAgenda;
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _refreshDetail();
    });
  }

  Future<void> _refreshDetail() async {
    final fresh = await context.read<AgendaProvider>().loadAgendaDetail(_agenda.id);
    if (fresh != null && mounted) {
      setState(() {
        _agenda = fresh;
      });
    }
  }

  Future<void> _pickAndUploadImage(ImageSource source) async {
    final picker = ImagePicker();
    final picked = await picker.pickImage(source: source, imageQuality: 82);
    if (picked == null || !mounted) return;

    await _uploadFile(picked.path, picked.name);
  }

  Future<void> _pickAndUploadDocument() async {
    final result = await FilePicker.platform.pickFiles(
      type: FileType.custom,
      allowedExtensions: ['jpg', 'jpeg', 'png', 'pdf'],
    );
    if (result == null || result.files.isEmpty || !mounted) return;
    final file = result.files.first;
    if (file.path == null) return;

    await _uploadFile(file.path!, file.name);
  }

  Future<void> _uploadFile(String path, String name) async {
    final repo = context.read<AgendaProvider>().agendaRepository;
    final messenger = ScaffoldMessenger.of(context);
    setState(() => _uploading = true);
    try {
      await repo.uploadDokumentasi(
        agendaId: _agenda.id,
        filePath: path,
        fileName: name,
      );
      await _refreshDetail();
      messenger.showSnackBar(
        const SnackBar(content: Text('Dokumentasi berhasil diunggah.')),
      );
    } catch (e) {
      messenger.showSnackBar(
        SnackBar(content: Text('Gagal mengunggah dokumentasi: $e')),
      );
    } finally {
      if (mounted) setState(() => _uploading = false);
    }
  }

  Future<void> _confirmDelete() async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Hapus Agenda?'),
        content: const Text('Agenda dan dokumentasi terkait akan dihapus permanen.'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            child: const Text('Batal'),
          ),
          ElevatedButton(
            onPressed: () => Navigator.pop(ctx, true),
            style: ElevatedButton.styleFrom(backgroundColor: Colors.red),
            child: const Text('Hapus'),
          ),
        ],
      ),
    );
    if (confirmed != true || !mounted) return;

    final ok = await context.read<AgendaProvider>().deleteAgenda(_agenda.id);
    if (ok && mounted) {
      Navigator.of(context).pop();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Detail Agenda'),
        actions: [
          IconButton(
            onPressed: () async {
              final updated = await Navigator.of(context).push<bool>(
                MaterialPageRoute(
                  builder: (_) => AgendaFormScreen(existingAgenda: _agenda),
                ),
              );
              if (updated == true) {
                await _refreshDetail();
              }
            },
            icon: const Icon(Icons.edit_outlined),
            tooltip: 'Ubah Agenda',
          ),
          IconButton(
            onPressed: _confirmDelete,
            icon: const Icon(Icons.delete_outline),
            tooltip: 'Hapus Agenda',
          ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      Expanded(
                        child: Text(
                          _agenda.judulAgenda,
                          style: const TextStyle(
                            fontSize: 18,
                            fontWeight: FontWeight.bold,
                          ),
                        ),
                      ),
                      StatusBadge(label: _agenda.labelStatus, statusKey: _agenda.status),
                    ],
                  ),
                  const Divider(height: 24),
                  _InfoRow(
                    label: 'Tanggal Pelaksanaan',
                    value: '${Formatters.dateRange(_agenda.tanggalMulai, _agenda.tanggalSelesai)} (${_agenda.durasiHari} Hari)',
                  ),
                  _InfoRow(label: 'Waktu', value: _agenda.waktuMulai ?? 'Seharian'),
                  _InfoRow(label: 'Tipe Lokasi', value: _agenda.labelTipeLokasi),
                  _InfoRow(label: 'Lokasi Tujuan', value: _agenda.lokasiDisplay),
                  _InfoRow(label: 'Kegiatan', value: _agenda.kegiatanNama ?? '-'),
                  _InfoRow(label: 'Jenis Kepentingan', value: _agenda.jenisKepentinganNama ?? '-'),
                  if (_agenda.nomorSuratTugas != null)
                    _InfoRow(label: 'Nomor Surat Tugas', value: _agenda.nomorSuratTugas!),
                  if (_agenda.deskripsi != null && _agenda.deskripsi!.isNotEmpty)
                    _InfoRow(label: 'Deskripsi', value: _agenda.deskripsi!),
                  if (_agenda.hasilKegiatan != null && _agenda.hasilKegiatan!.isNotEmpty)
                    _InfoRow(label: 'Laporan Hasil Kegiatan', value: _agenda.hasilKegiatan!),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Card(
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text(
                        'Dokumentasi (${_agenda.dokumentasi.length}/10)',
                        style: const TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                      ),
                      if (_uploading)
                        const SizedBox(
                          height: 18,
                          width: 18,
                          child: CircularProgressIndicator(strokeWidth: 2),
                        ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: [
                      OutlinedButton.icon(
                        onPressed: _uploading
                            ? null
                            : () => _pickAndUploadImage(ImageSource.camera),
                        icon: const Icon(Icons.camera_alt_outlined, size: 18),
                        label: const Text('Kamera'),
                      ),
                      OutlinedButton.icon(
                        onPressed: _uploading
                            ? null
                            : () => _pickAndUploadImage(ImageSource.gallery),
                        icon: const Icon(Icons.photo_library_outlined, size: 18),
                        label: const Text('Galeri'),
                      ),
                      OutlinedButton.icon(
                        onPressed: _uploading ? null : _pickAndUploadDocument,
                        icon: const Icon(Icons.attach_file, size: 18),
                        label: const Text('PDF / Berkas'),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  if (_agenda.dokumentasi.isEmpty)
                    const Text(
                      'Belum ada file dokumentasi.',
                      style: TextStyle(color: Colors.grey),
                    )
                  else
                    ..._agenda.dokumentasi.map(
                      (dok) => ListTile(
                        contentPadding: EdgeInsets.zero,
                        leading: Icon(
                          dok.isPdf ? Icons.picture_as_pdf : Icons.image_outlined,
                          color: dok.isPdf ? Colors.red : Colors.blue,
                        ),
                        title: Text(dok.namaFile),
                        subtitle: Text(dok.ukuranFormatted ?? '${dok.ukuran} B'),
                        trailing: IconButton(
                          icon: const Icon(Icons.delete_outline, color: Colors.red),
                          onPressed: () async {
                            final repo = context.read<AgendaProvider>().agendaRepository;
                            await repo.deleteDokumentasi(_agenda.id, dok.id);
                            await _refreshDetail();
                          },
                        ),
                      ),
                    ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _InfoRow extends StatelessWidget {
  final String label;
  final String value;

  const _InfoRow({required this.label, required this.value});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.only(bottom: 10),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            label,
            style: TextStyle(fontSize: 12, color: Colors.grey.shade600),
          ),
          const SizedBox(height: 2),
          Text(
            value,
            style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500),
          ),
        ],
      ),
    );
  }
}
