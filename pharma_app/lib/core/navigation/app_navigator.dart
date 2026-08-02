import 'package:flutter/widgets.dart';

class AppNavigator {
  AppNavigator._();

  static final GlobalKey<NavigatorState> navigatorKey =
      GlobalKey<NavigatorState>();

  static Future<void> goToLogin() async {
    final navigator = navigatorKey.currentState;
    if (navigator == null) {
      return;
    }

    await navigator.pushNamedAndRemoveUntil('/login', (route) => false);
  }
}
