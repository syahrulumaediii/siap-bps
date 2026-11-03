import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../dashboard/repositories/sikat_data_repository.dart';
import '../models/agenda_model.dart';
import '../providers/agenda_provider.dart';

class AgendaFormScreen extends StatefulWidget {
  final AgendaModel? existingAgenda;

  const AgendaFormScreen({
    super.key,
    this.existingAgenda,
  });

  @override
  State<AgendaFormScreen> createState() => _AgendaFormScreenState();
}

class _AgendaFormScreenState extends State<AgendaFormScreen> {
  final _formKey = GlobalKey<FormState>();
  late final TextEditingController _judulCtrl;
  late final TextEditingController _tglMulaiCtrl;
  late final TextEditingController _tglSelesaiCtrl;
  late final TextEditingController _lokasiLuarCtrl;
  late final TextEditingController _deskripsiCtrl;
  late final TextEditingController _hasilCtrl;

  String _tipeLokasi = 'dalam_kabupaten';
  String _status = 'direncanakan';
  int? _kegiatanId;
  int? _kecamatanId;
  int? _jenisKepentinganId;

  List<Map<String, dynamic>> _kegiatanOptions = [];
  List<Map<String, dynamic>> _kecamatanOptions = [];
  List<Map<String, dynamic>> _jenisKepentinganOptions = [];

  @override
  void initState() {
    super.initState();
    final a = widget.existingAgenda;
    final today = DateTime.now().toIso8601String().split('T').first;
    _judulCtrl = TextEditingController(text: a?.judulAgenda ?? '');
    _tglMulaiCtrl = TextEditingController(text: a?.tanggalMulai ?? today);
    _tglSelesaiCtrl = TextEditingController(text: a?.tanggalSelesai ?? today);
    _lokasiLuarCtrl = TextEditingController(text: a?.lokasiLuar ?? '');
    _deskripsiCtrl = TextEditingController(text: a?.deskripsi ?? '');
    _hasilCtrl = TextEditingController(text: a?.hasilKegiatan ?? '');

    if (a != null) {
      _tipeLokasi = a.tipeLokasi;
      _status = a.status;
      _kegiatanId = a.kegiatanId;
      _kecamatanId = a.kecamatanId;
      _jenisKepentinganId = a.jenisKepentinganId;
    }

    _loadMasterOptions();
  }

  Future<void> _loadMasterOptions() async {
    try {
      final data = await context.read<SikatDataRepository>().fetchMasterOptions();
      if (!mounted) return;
      setState(() {
        _kegiatanOptions = ((data['kegiatan'] as List<dynamic>?) ?? [])
            .whereType<Map<String, dynamic>>()
            .toList();
        _kecamatanOptions = ((data['kecamatan'] as List<dynamic>?) ?? [])
            .whereType<Map<String, dynamic>>()
            .toList();
        _jenisKepentinganOptions = ((data['jenis_kepentingan'] as List<dynamic>?) ?? [])
            .whereType<Map<String, dynamic>>()
            .toList();
      });
    } catch (_) {
      // Master options optional fallback in form
    }
  }

  @override
  void dispose() {
    _judulCtrl.dispose();
    _tglMulaiCtrl.dispose();
    _tglSelesaiCtrl.dispose();
    _lokasiLuarCtrl.dispose();
    _deskripsiCtrl.dispose();
    _hasilCtrl.dispose();
    super.dispose();
  }

  Future<void> _submit() async {
    if (!_formKey.currentState!.validate()) return;

    final payload = <String, dynamic>{
      'judul_agenda': _judulCtrl.text.trim(),
      'tanggal_mulai': _tglMulaiCtrl.text.trim(),
      'tanggal_selesai': _tglSelesaiCtrl.text.trim(),
      'tipe_lokasi': _tipeLokasi,
      'status': _status,
      'kegiatan_id': _kegiatanId,
      'kecamatan_id': _tipeLokasi == 'dalam_kabupaten' ? _kecamatanId : null,
      'lokasi_luar': _tipeLokasi == 'luar_kabupaten' ? _lokasiLuarCtrl.text.trim() : null,
      'jenis_kepentingan_id': _jenisKepentinganId,
      'deskripsi': _deskripsiCtrl.text.trim(),
      'hasil_kegiatan': _hasilCtrl.text.trim(),
    };

    final ok = await context.read<AgendaProvider>().saveAgenda(
          id: widget.existingAgenda?.id,
          payload: payload,
        );

    if (ok && mounted) {
      Navigator.of(context).pop(true);
    }
  }

  @override
  Widget build(BuildContext context) {
    final provider = context.watch<AgendaProvider>();

    return Scaffold(
      appBar: AppBar(
        title: Text(widget.existingAgenda == null ? 'Tambah Agenda' : 'Ubah Agenda'),
      ),
      body: Form(
        key: _formKey,
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              if (provider.errorMessage != null) ...[
                Container(
                  key: const Key('agenda_form_error_banner'),
                  padding: const EdgeInsets.all(12),
                  margin: const EdgeInsets.only(bottom: 16),
                  decoration: BoxDecoration(
                    color: Colors.red.shade50,
                    borderRadius: BorderRadius.circular(10),
                    border: Border.all(color: Colors.red.shade200),
                  ),
                  child: Text(
                    provider.errorMessage!,
                    style: TextStyle(color: Colors.red.shade800),
                  ),
                ),
              ],
              TextFormField(
              key: const Key('judul_agenda_input'),
              controller: _judulCtrl,
              decoration: const InputDecoration(labelText: 'Judul Agenda *'),
              validator: (val) =>
                  (val == null || val.trim().isEmpty) ? 'Judul agenda wajib diisi.' : null,
            ),
            const SizedBox(height: 14),
            Row(
              children: [
                Expanded(
                  child: TextFormField(
                    controller: _tglMulaiCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Tanggal Mulai (YYYY-MM-DD)',
                    ),
                    validator: (val) =>
                        (val == null || val.isEmpty) ? 'Wajib diisi' : null,
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: TextFormField(
                    controller: _tglSelesaiCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Tanggal Selesai (YYYY-MM-DD)',
                    ),
                    validator: (val) =>
                        (val == null || val.isEmpty) ? 'Wajib diisi' : null,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 14),
            DropdownButtonFormField<String>(
              initialValue: _tipeLokasi,
              decoration: const InputDecoration(labelText: 'Tipe Lokasi *'),
              items: const [
                DropdownMenuItem(value: 'dalam_kabupaten', child: Text('Dalam Kabupaten')),
                DropdownMenuItem(value: 'luar_kabupaten', child: Text('Luar Kabupaten')),
              ],
              onChanged: (val) {
                if (val != null) setState(() => _tipeLokasi = val);
              },
            ),
            const SizedBox(height: 14),
            if (_tipeLokasi == 'dalam_kabupaten' && _kecamatanOptions.isNotEmpty)
              DropdownButtonFormField<int?>(
                initialValue: _kecamatanId,
                decoration: const InputDecoration(labelText: 'Kecamatan Tujuan *'),
                items: _kecamatanOptions
                    .map(
                      (k) => DropdownMenuItem<int?>(
                        value: (k['id'] as num).toInt(),
                        child: Text(k['nama_kecamatan']?.toString() ?? '-'),
                      ),
                    )
                    .toList(),
                onChanged: (val) => setState(() => _kecamatanId = val),
              )
            else if (_tipeLokasi == 'luar_kabupaten')
              TextFormField(
                controller: _lokasiLuarCtrl,
                decoration: const InputDecoration(labelText: 'Kota / Lokasi Luar Kabupaten *'),
              ),
            const SizedBox(height: 14),
            if (_kegiatanOptions.isNotEmpty) ...[
              DropdownButtonFormField<int?>(
                initialValue: _kegiatanId,
                decoration: const InputDecoration(labelText: 'Kegiatan'),
                items: _kegiatanOptions
                    .map(
                      (k) => DropdownMenuItem<int?>(
                        value: (k['id'] as num).toInt(),
                        child: Text(k['nama_kegiatan']?.toString() ?? '-'),
                      ),
                    )
                    .toList(),
                onChanged: (val) => setState(() => _kegiatanId = val),
              ),
              const SizedBox(height: 14),
            ],
            if (_jenisKepentinganOptions.isNotEmpty) ...[
              DropdownButtonFormField<int?>(
                initialValue: _jenisKepentinganId,
                decoration: const InputDecoration(labelText: 'Jenis Kepentingan'),
                items: _jenisKepentinganOptions
                    .map(
                      (j) => DropdownMenuItem<int?>(
                        value: (j['id'] as num).toInt(),
                        child: Text(j['nama']?.toString() ?? '-'),
                      ),
                    )
                    .toList(),
                onChanged: (val) => setState(() => _jenisKepentinganId = val),
              ),
              const SizedBox(height: 14),
            ],
            DropdownButtonFormField<String>(
              initialValue: _status,
              decoration: const InputDecoration(labelText: 'Status Agenda'),
              items: const [
                DropdownMenuItem(value: 'direncanakan', child: Text('Direncanakan')),
                DropdownMenuItem(value: 'selesai', child: Text('Selesai')),
                DropdownMenuItem(value: 'dibatalkan', child: Text('Dibatalkan')),
              ],
              onChanged: (val) {
                if (val != null) setState(() => _status = val);
              },
            ),
            const SizedBox(height: 14),
            TextFormField(
              controller: _deskripsiCtrl,
              maxLines: 3,
              decoration: const InputDecoration(labelText: 'Deskripsi Agenda'),
            ),
            const SizedBox(height: 14),
              TextFormField(
                controller: _hasilCtrl,
                maxLines: 4,
                decoration: const InputDecoration(
                  labelText: 'Laporan / Hasil Pelaksanaan Kegiatan',
                  hintText: 'Wajib diisi apabila status agenda diubah menjadi Selesai',
                ),
              ),
            ],
          ),
        ),
      ),
      bottomNavigationBar: SafeArea(
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: ElevatedButton(
            key: const Key('save_agenda_button'),
            onPressed: provider.isLoading ? null : _submit,
            child: provider.isLoading
                ? const SizedBox(
                    height: 20,
                    width: 20,
                    child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                  )
                : const Text('Simpan Agenda'),
          ),
        ),
      ),
    );
  }
}
