import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'core/network/api_client.dart';
import 'core/storage/token_storage.dart';
import 'core/theme/app_theme.dart';
import 'features/agenda/providers/agenda_provider.dart';
import 'features/agenda/repositories/agenda_repository.dart';
import 'features/auth/providers/auth_provider.dart';
import 'features/auth/repositories/auth_repository.dart';
import 'features/auth/screens/login_screen.dart';
import 'features/dashboard/repositories/sikat_data_repository.dart';
import 'shared/widgets/main_navigation_shell.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  final tokenStorage = SecureTokenStorage();
  late final AuthProvider authProvider;

  final apiClient = ApiClient(
    tokenStorage: tokenStorage,
    onUnauthorized: () {
      authProvider.handleUnauthorized();
    },
  );

  final authRepository = AuthRepository(
    apiClient: apiClient,
    tokenStorage: tokenStorage,
  );
  authProvider = AuthProvider(authRepository: authRepository);

  final agendaRepository = AgendaRepository(apiClient: apiClient);
  final sikatDataRepository = SikatDataRepository(apiClient: apiClient);

  runApp(
    SikatMobileApp(
      authProvider: authProvider,
      agendaProvider: AgendaProvider(agendaRepository: agendaRepository),
      sikatDataRepository: sikatDataRepository,
    ),
  );
}

class SikatMobileApp extends StatefulWidget {
  final AuthProvider authProvider;
  final AgendaProvider agendaProvider;
  final SikatDataRepository sikatDataRepository;

  const SikatMobileApp({
    super.key,
    required this.authProvider,
    required this.agendaProvider,
    required this.sikatDataRepository,
  });

  @override
  State<SikatMobileApp> createState() => _SikatMobileAppState();
}

class _SikatMobileAppState extends State<SikatMobileApp> {
  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      widget.authProvider.checkSession();
    });
  }

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider<AuthProvider>.value(value: widget.authProvider),
        ChangeNotifierProvider<AgendaProvider>.value(value: widget.agendaProvider),
        Provider<SikatDataRepository>.value(value: widget.sikatDataRepository),
      ],
      child: MaterialApp(
        title: 'SiKAT Mobile - BPS Kab. Cirebon',
        debugShowCheckedModeBanner: false,
        theme: AppTheme.lightTheme(),
        home: Consumer<AuthProvider>(
          builder: (context, auth, _) {
            if (auth.isAuthenticated) {
              return const MainNavigationShell();
            }
            return const LoginScreen();
          },
        ),
      ),
    );
  }
}
