import 'package:flutter/material.dart';
import 'package:pharma/core/navigation/app_navigator.dart';
import 'package:pharma/core/session/app_session.dart';
import 'package:pharma/core/theme/app_theme.dart';
import 'package:pharma/core/theme/app_theme_controller.dart';
import 'package:pharma/features/Auth/pages/login_view.dart';
import 'package:pharma/features/Auth/pages/register_view.dart';
import 'package:pharma/features/home/pages/home_page.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();

  runApp(const MyApp());
}

class MyApp extends StatefulWidget {
  const MyApp({super.key});

  @override
  State<MyApp> createState() => _MyAppState();
}

class _MyAppState extends State<MyApp> {
  late bool _wasAuthenticated;

  @override
  void initState() {
    super.initState();
    _wasAuthenticated = AppSession.instance.isAuthenticated;
    AppSession.instance.addListener(_handleSessionChange);
  }

  @override
  void dispose() {
    AppSession.instance.removeListener(_handleSessionChange);
    super.dispose();
  }

  void _handleSessionChange() {
    final isAuthenticated = AppSession.instance.isAuthenticated;
    if (_wasAuthenticated && !isAuthenticated) {
      WidgetsBinding.instance.addPostFrameCallback((_) {
        AppNavigator.goToLogin();
      });
    }

    _wasAuthenticated = isAuthenticated;
  }

  @override
  Widget build(BuildContext context) {
    return AnimatedBuilder(
      animation: Listenable.merge([
        AppSession.instance,
        AppThemeController.instance,
      ]),
      builder: (context, _) {
        return MaterialApp(
          navigatorKey: AppNavigator.navigatorKey,
          debugShowCheckedModeBanner: false,
          title: 'Pharma App',
          theme: AppTheme.light(),
          darkTheme: AppTheme.dark(),
          themeMode: AppThemeController.instance.themeMode,
          routes: {
            '/login': (context) => const LoginPage(),
            '/register': (context) => const RegisterView(),
          },
          home: AppSession.instance.isAuthenticated
              ? const HomePage()
              : const LoginPage(),
        );
      },
    );
  }
}
