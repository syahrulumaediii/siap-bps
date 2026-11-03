import 'package:flutter/material.dart';
import '../../core/theme/app_theme.dart';

class StatusBadge extends StatelessWidget {
  final String label;
  final String statusKey;

  const StatusBadge({
    super.key,
    required this.label,
    required this.statusKey,
  });

  Color _backgroundColor() {
    switch (statusKey.toLowerCase()) {
      case 'selesai':
      case 'disetujui':
      case 'dicairkan':
      case 'diverifikasi':
        return AppTheme.secondaryGreen.withValues(alpha: 0.15);
      case 'direncanakan':
      case 'diajukan':
      case 'diproses':
      case 'dokumen_diperiksa':
      case 'proses_pencairan':
      case 'baru':
        return AppTheme.primaryBlue.withValues(alpha: 0.15);
      case 'perlu_revisi':
      case 'revisi':
      case 'draft':
        return AppTheme.accentOrange.withValues(alpha: 0.18);
      case 'dibatalkan':
      case 'ditolak':
        return Colors.red.withValues(alpha: 0.15);
      default:
        return Colors.grey.withValues(alpha: 0.18);
    }
  }

  Color _foregroundColor() {
    switch (statusKey.toLowerCase()) {
      case 'selesai':
      case 'disetujui':
      case 'dicairkan':
      case 'diverifikasi':
        return AppTheme.secondaryGreen;
      case 'direncanakan':
      case 'diajukan':
      case 'diproses':
      case 'dokumen_diperiksa':
      case 'proses_pencairan':
      case 'baru':
        return AppTheme.primaryBlue;
      case 'perlu_revisi':
      case 'revisi':
      case 'draft':
        return AppTheme.accentOrange;
      case 'dibatalkan':
      case 'ditolak':
        return Colors.red.shade700;
      default:
        return Colors.grey.shade800;
    }
  }

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: _backgroundColor(),
        borderRadius: BorderRadius.circular(20),
      ),
      child: Text(
        label,
        style: TextStyle(
          color: _foregroundColor(),
          fontSize: 12,
          fontWeight: FontWeight.w600,
        ),
      ),
    );
  }
}
