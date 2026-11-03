import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import '../../../core/theme/app_theme.dart';
import '../../../core/utils/formatters.dart';
import '../../../shared/widgets/status_badge.dart';
import '../../auth/providers/auth_provider.dart';
import '../repositories/sikat_data_repository.dart';

class DashboardScreen extends StatefulWidget {
  final VoidCallback? onOpenAgenda;
  final VoidCallback? onOpenNotifikasi;

  const DashboardScreen({
    super.key,
    this.onOpenAgenda,
    this.onOpenNotifikasi,
  });

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  Future<DashboardSummary>? _future;

  @override
  void initState() {
    super.initState();
    _reload();
  }

  void _reload() {
    setState(() {
      _future = context.read<SikatDataRepository>().fetchDashboard();
    });
  }

  @override
  Widget build(BuildContext context) {
    final user = context.watch<AuthProvider>().user;

    return RefreshIndicator(
      onRefresh: () async => _reload(),
      child: FutureBuilder<DashboardSummary>(
        future: _future,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snapshot.hasError) {
            return ListView(
              padding: const EdgeInsets.all(24),
              children: [
                Text(
                  'Gagal memuat dashboard: ${snapshot.error}',
                  style: const TextStyle(color: Colors.red),
                ),
                const SizedBox(height: 12),
                ElevatedButton(
                  onPressed: _reload,
                  child: const Text('Coba Lagi'),
                ),
              ],
            );
          }

          final data = snapshot.data!;
          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              Card(
                color: AppTheme.primaryBlue,
                child: Padding(
                  padding: const EdgeInsets.all(16),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        'Selamat datang,',
                        style: TextStyle(color: Colors.white.withValues(alpha: 0.85), fontSize: 13),
                      ),
                      const SizedBox(height: 4),
                      Text(
                        user?.nama ?? 'Pegawai BPS',
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 18,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        'NIP: ${user?.nip ?? '-'} • ${user?.timNama ?? 'BPS Kab. Cirebon'}',
                        style: TextStyle(color: Colors.white.withValues(alpha: 0.85), fontSize: 12),
                      ),
                    ],
                  ),
                ),
              ),
              const SizedBox(height: 16),
              GridView.count(
                crossAxisCount: 2,
                shrinkWrap: true,
                physics: const NeverScrollableScrollPhysics(),
                mainAxisSpacing: 10,
                crossAxisSpacing: 10,
                childAspectRatio: 1.65,
                children: [
                  _SummaryTile(
                    title: 'Agenda Hari Ini',
                    value: '${data.agendaHariIni}',
                    icon: Icons.today_rounded,
                    color: AppTheme.primaryBlue,
                  ),
                  _SummaryTile(
                    title: 'Agenda Mendatang',
                    value: '${data.agendaMendatang}',
                    icon: Icons.upcoming_rounded,
                    color: AppTheme.secondaryGreen,
                  ),
                  _SummaryTile(
                    title: 'Agenda Selesai',
                    value: '${data.agendaSelesai}',
                    icon: Icons.task_alt_rounded,
                    color: Colors.teal,
                  ),
                  _SummaryTile(
                    title: 'Cuti Aktif',
                    value: '${data.cutiAktif}',
                    icon: Icons.beach_access_rounded,
                    color: AppTheme.accentOrange,
                  ),
                  _SummaryTile(
                    title: 'SPPD & SPJ Aktif',
                    value: '${data.sppdBerjalan + data.spjBerjalan}',
                    icon: Icons.flight_takeoff_rounded,
                    color: Colors.indigo,
                  ),
                  _SummaryTile(
                    title: 'Disposisi & Notif',
                    value: '${data.disposisiAktif} / ${data.notifikasiBelumDibaca}',
                    icon: Icons.notifications_active_rounded,
                    color: Colors.deepOrange,
                  ),
                ],
              ),
              const SizedBox(height: 20),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    'Agenda Terdekat Saya',
                    style: TextStyle(fontSize: 16, fontWeight: FontWeight.bold),
                  ),
                  if (widget.onOpenAgenda != null)
                    TextButton(
                      onPressed: widget.onOpenAgenda,
                      child: const Text('Lihat Semua'),
                    ),
                ],
              ),
              if (data.agendaTerdekat.isEmpty)
                const Card(
                  child: Padding(
                    padding: EdgeInsets.all(20),
                    child: Text(
                      'Tidak ada agenda terdekat dalam waktu dekat.',
                      textAlign: TextAlign.center,
                    ),
                  ),
                )
              else
                ...data.agendaTerdekat.map(
                  (a) => Card(
                    margin: const EdgeInsets.only(bottom: 10),
                    child: ListTile(
                      title: Text(
                        a.judulAgenda,
                        style: const TextStyle(fontWeight: FontWeight.w600),
                      ),
                      subtitle: Text(
                        '${Formatters.dateRange(a.tanggalMulai, a.tanggalSelesai)} • ${a.lokasiDisplay}',
                      ),
                      trailing: StatusBadge(label: a.labelStatus, statusKey: a.status),
                    ),
                  ),
                ),
            ],
          );
        },
      ),
    );
  }
}

class _SummaryTile extends StatelessWidget {
  final String title;
  final String value;
  final IconData icon;
  final Color color;

  const _SummaryTile({
    required this.title,
    required this.value,
    required this.icon,
    required this.color,
  });

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Row(
          children: [
            CircleAvatar(
              backgroundColor: color.withValues(alpha: 0.14),
              foregroundColor: color,
              child: Icon(icon, size: 22),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Column(
                mainAxisAlignment: MainAxisAlignment.center,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    value,
                    style: TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: color,
                    ),
                  ),
                  Text(
                    title,
                    maxLines: 2,
                    overflow: TextOverflow.ellipsis,
                    style: const TextStyle(fontSize: 11, color: Colors.black87),
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }
}
