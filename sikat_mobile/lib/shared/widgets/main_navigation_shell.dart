import 'package:flutter/material.dart';
import '../../features/agenda/screens/agenda_list_screen.dart';
import '../../features/dashboard/screens/dashboard_screen.dart';
import '../../features/kalender/screens/kalender_screen.dart';
import '../../features/notifikasi/screens/notifikasi_screen.dart';
import '../../features/profile/screens/profile_screen.dart';

class MainNavigationShell extends StatefulWidget {
  const MainNavigationShell({super.key});

  @override
  State<MainNavigationShell> createState() => _MainNavigationShellState();
}

class _MainNavigationShellState extends State<MainNavigationShell> {
  int _selectedIndex = 0;

  static const _titles = [
    'Dashboard SiKAT',
    'Agenda Saya',
    'Kalender Saya',
    'Profil & Modul',
  ];

  @override
  Widget build(BuildContext context) {
    final pages = [
      DashboardScreen(
        onOpenAgenda: () => setState(() => _selectedIndex = 1),
      ),
      const AgendaListScreen(),
      const KalenderScreen(),
      const ProfileScreen(),
    ];

    return Scaffold(
      appBar: AppBar(
        title: Text(_titles[_selectedIndex]),
        actions: [
          IconButton(
            onPressed: () {
              Navigator.of(context).push(
                MaterialPageRoute(builder: (_) => const NotifikasiScreen()),
              );
            },
            icon: const Icon(Icons.notifications_outlined),
            tooltip: 'Notifikasi',
          ),
        ],
      ),
      body: pages[_selectedIndex],
      bottomNavigationBar: NavigationBar(
        selectedIndex: _selectedIndex,
        onDestinationSelected: (idx) => setState(() => _selectedIndex = idx),
        destinations: const [
          NavigationDestination(
            icon: Icon(Icons.dashboard_outlined),
            selectedIcon: Icon(Icons.dashboard),
            label: 'Dashboard',
          ),
          NavigationDestination(
            icon: Icon(Icons.event_note_outlined),
            selectedIcon: Icon(Icons.event_note),
            label: 'Agenda',
          ),
          NavigationDestination(
            icon: Icon(Icons.calendar_month_outlined),
            selectedIcon: Icon(Icons.calendar_month),
            label: 'Kalender',
          ),
          NavigationDestination(
            icon: Icon(Icons.person_outline),
            selectedIcon: Icon(Icons.person),
            label: 'Profil',
          ),
        ],
      ),
    );
  }
}
