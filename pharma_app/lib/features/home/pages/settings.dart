import 'package:flutter/material.dart';
import 'package:pharma/core/session/app_session.dart';
import 'package:pharma/core/theme/app_theme_controller.dart';
import 'package:pharma/core/models/current_user.dart';
import 'package:pharma/core/services/laravel_api_client.dart';

class SettingsPage extends StatefulWidget {
  const SettingsPage({super.key});

  @override
  State<SettingsPage> createState() => _SettingsPageState();
}

class _SettingsPageState extends State<SettingsPage> {
  bool _allowNotifications = true;
  bool _isLoggingOut = false;

  final LaravelApiClient _apiClient = LaravelApiClient();

  Future<void> _logout() async {
    if (_isLoggingOut) {
      return;
    }

    setState(() {
      _isLoggingOut = true;
    });

    final token = AppSession.instance.token;

    if (token != null) {
      try {
        await _apiClient.logout(token);
      } catch (_) {
        // Clear the local session even if the API logout fails.
      }
    }

    if (!mounted) {
      return;
    }

    AppSession.instance.clear();
  }

  void _showSoonMessage(String title) {
    ScaffoldMessenger.of(
      context,
    ).showSnackBar(SnackBar(content: Text('$title ستكون متاحة قريباً.')));
  }

  @override
  Widget build(BuildContext context) {
    final user = AppSession.instance.user;
    final roleLabel = _roleLabel(user);
    final themeController = AppThemeController.instance;

    return AnimatedBuilder(
      animation: themeController,
      builder: (context, _) {
        final theme = Theme.of(context);
        final colorScheme = theme.colorScheme;
        return Directionality(
          textDirection: TextDirection.rtl,
          child: ListView(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 120),
            children: [
              _ProfileHeroCard(user: user, roleLabel: roleLabel),
              const SizedBox(height: 18),
              const _SectionTitle(title: 'تفضيلات الاستخدام'),
              const SizedBox(height: 10),
              _SurfaceCard(
                child: Column(
                  children: [
                    _PreferenceTile(
                      icon: themeController.isDarkMode
                          ? Icons.dark_mode_outlined
                          : Icons.light_mode_outlined,
                      title: 'الوضع الداكن',
                      subtitle: themeController.isDarkMode
                          ? 'مفعل الآن على مستوى التطبيق'
                          : 'موقوف حاليًا، التطبيق في الوضع النهاري',
                      value: themeController.isDarkMode,
                      onChanged: themeController.setDarkMode,
                    ),
                    const _SectionDivider(),
                    _PreferenceTile(
                      icon: Icons.notifications_active_outlined,
                      title: 'الإشعارات',
                      subtitle: 'استقبال تنبيهات المخالفات والمتابعات',
                      value: _allowNotifications,
                      onChanged: (value) {
                        setState(() {
                          _allowNotifications = value;
                        });
                      },
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 18),
              const _SectionTitle(title: 'الحساب'),
              const SizedBox(height: 10),
              _SurfaceCard(
                child: Column(
                  children: [
                    _ActionTile(
                      icon: Icons.person_outline_rounded,
                      title: 'تعديل الملف الشخصي',
                      subtitle: 'تحديث بيانات المستخدم الأساسية',
                      onTap: () => _showSoonMessage('تعديل الملف الشخصي'),
                    ),
                    const _SectionDivider(),
                    _ActionTile(
                      icon: Icons.lock_outline_rounded,
                      title: 'تغيير كلمة المرور',
                      subtitle: 'رفع أمان الحساب وتحديث كلمة المرور',
                      onTap: () => _showSoonMessage('تغيير كلمة المرور'),
                    ),
                    const _SectionDivider(),
                    _ActionTile(
                      icon: Icons.verified_user_outlined,
                      title: 'الصلاحيات والأدوار',
                      subtitle: user == null
                          ? 'لا توجد بيانات مستخدم حالياً'
                          : '${user.roles.length} أدوار و ${user.permissions.length} صلاحيات',
                      onTap: () => _showPermissionsSheet(user),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 18),
              const _SectionTitle(title: 'جلسة العمل'),
              const SizedBox(height: 10),
              _SurfaceCard(
                child: Column(
                  children: [
                    _StatusRow(
                      label: 'البريد الإلكتروني',
                      value: user?.email ?? 'غير متوفر',
                    ),
                    const _SectionDivider(),
                    _StatusRow(label: 'نوع الحساب', value: roleLabel),
                    const _SectionDivider(),
                    _StatusRow(
                      label: 'حالة الجلسة',
                      value: AppSession.instance.isAuthenticated
                          ? 'نشطة'
                          : 'غير نشطة',
                      valueColor: AppSession.instance.isAuthenticated
                          ? Colors.green.shade600
                          : const Color(0xFFC62828),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 22),
              SizedBox(
                height: 54,
                child: FilledButton.icon(
                  onPressed: _isLoggingOut ? null : _logout,
                  style: FilledButton.styleFrom(
                    backgroundColor: const Color(0xFFC62828),
                    foregroundColor: colorScheme.onError,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(18),
                    ),
                  ),
                  icon: _isLoggingOut
                      ? const SizedBox(
                          height: 18,
                          width: 18,
                          child: CircularProgressIndicator(
                            strokeWidth: 2,
                            color: Colors.white,
                          ),
                        )
                      : const Icon(Icons.logout_rounded),
                  label: Text(
                    _isLoggingOut ? 'جارٍ تسجيل الخروج...' : 'تسجيل الخروج',
                  ),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  void _showPermissionsSheet(CurrentUser? user) {
    showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.transparent,
      builder: (context) {
        final theme = Theme.of(context);
        final roles = user?.roles ?? const <String>[];
        final permissions = user?.permissions ?? const <String>[];

        return Directionality(
          textDirection: TextDirection.rtl,
          child: Container(
            padding: const EdgeInsets.fromLTRB(20, 16, 20, 28),
            decoration: BoxDecoration(
              color: Theme.of(context).colorScheme.surface,
              borderRadius: const BorderRadius.vertical(
                top: Radius.circular(28),
              ),
            ),
            child: SafeArea(
              top: false,
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Center(
                    child: Container(
                      width: 46,
                      height: 5,
                      decoration: BoxDecoration(
                        color: Theme.of(context).dividerColor,
                        borderRadius: BorderRadius.circular(999),
                      ),
                    ),
                  ),
                  const SizedBox(height: 18),
                  Text(
                    'الأدوار والصلاحيات',
                    style: TextStyle(
                      fontSize: 20,
                      fontWeight: FontWeight.w800,
                      color: theme.colorScheme.onSurface,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Text(
                    'هذه البيانات قادمة من حساب Laravel الحالي.',
                    style: TextStyle(
                      color: theme.textTheme.bodyMedium?.color?.withValues(
                        alpha: 0.72,
                      ),
                    ),
                  ),
                  const SizedBox(height: 18),
                  Text(
                    'الأدوار',
                    style: TextStyle(
                      fontWeight: FontWeight.w800,
                      fontSize: 16,
                      color: theme.colorScheme.onSurface,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: roles.isEmpty
                        ? const [
                            _InfoChip(
                              label: 'لا توجد أدوار',
                              background: Color(0xFFF1F5F9),
                              foreground: Color(0xFF64748B),
                            ),
                          ]
                        : roles
                              .map(
                                (role) => _InfoChip(
                                  label: role,
                                  background: const Color(0xFFE3F2FD),
                                  foreground: const Color(0xFF1565C0),
                                ),
                              )
                              .toList(),
                  ),
                  const SizedBox(height: 18),
                  Text(
                    'الصلاحيات',
                    style: TextStyle(
                      fontWeight: FontWeight.w800,
                      fontSize: 16,
                      color: theme.colorScheme.onSurface,
                    ),
                  ),
                  const SizedBox(height: 8),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: permissions.isEmpty
                        ? const [
                            _InfoChip(
                              label: 'لا توجد صلاحيات',
                              background: Color(0xFFF1F5F9),
                              foreground: Color(0xFF64748B),
                            ),
                          ]
                        : permissions
                              .map(
                                (permission) => _InfoChip(
                                  label: permission,
                                  background: const Color(0xFFE8F5E9),
                                  foreground: const Color(0xFF2E7D32),
                                ),
                              )
                              .toList(),
                  ),
                ],
              ),
            ),
          ),
        );
      },
    );
  }

  String _roleLabel(CurrentUser? user) {
    if (user == null || user.roles.isEmpty) {
      return 'مستخدم النظام';
    }

    final firstRole = user.roles.first;
    switch (firstRole) {
      case 'super-admin':
        return 'مدير النظام';
      case 'pharmacist':
        return 'مفتش / صيدلي';
      default:
        return firstRole;
    }
  }
}

class _ProfileHeroCard extends StatelessWidget {
  const _ProfileHeroCard({required this.user, required this.roleLabel});

  final CurrentUser? user;
  final String roleLabel;

  @override
  Widget build(BuildContext context) {
    final initials = _buildInitials(user?.name ?? '');

    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF0F4C81), Color(0xFF2B7BBB), Color(0xFF66B7E8)],
          begin: Alignment.topRight,
          end: Alignment.bottomLeft,
        ),
        borderRadius: BorderRadius.circular(28),
        boxShadow: const [
          BoxShadow(
            color: Color(0x220F4C81),
            blurRadius: 22,
            offset: Offset(0, 12),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              CircleAvatar(
                radius: 30,
                backgroundColor: Colors.white.withValues(alpha: 0.2),
                child: Text(
                  initials,
                  style: const TextStyle(
                    color: Colors.white,
                    fontWeight: FontWeight.w800,
                    fontSize: 22,
                  ),
                ),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      user?.name ?? 'مستخدم غير معروف',
                      style: const TextStyle(
                        color: Colors.white,
                        fontSize: 24,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                    const SizedBox(height: 4),
                    Text(
                      user?.email ?? 'لا يوجد بريد إلكتروني',
                      maxLines: 1,
                      overflow: TextOverflow.ellipsis,
                      style: const TextStyle(
                        color: Colors.white70,
                        fontSize: 14,
                      ),
                    ),
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 18),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              _GlassChip(icon: Icons.verified_user_outlined, label: roleLabel),
              _GlassChip(
                icon: Icons.security_outlined,
                label: user == null
                    ? '0 صلاحيات'
                    : '${user!.permissions.length} صلاحيات',
              ),
            ],
          ),
        ],
      ),
    );
  }

  String _buildInitials(String value) {
    final parts = value.trim().split(RegExp(r'\s+')).where((part) {
      return part.isNotEmpty;
    }).toList();

    if (parts.isEmpty) {
      return 'U';
    }

    final first = parts.first.characters.first;
    final second = parts.length > 1 ? parts[1].characters.first : '';
    return '$first$second'.toUpperCase();
  }
}

class _GlassChip extends StatelessWidget {
  const _GlassChip({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.16),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 16, color: Colors.white),
          const SizedBox(width: 6),
          Text(
            label,
            style: const TextStyle(
              color: Colors.white,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
  }
}

class _SectionTitle extends StatelessWidget {
  const _SectionTitle({required this.title});

  final String title;

  @override
  Widget build(BuildContext context) {
    return Text(
      title,
      style: TextStyle(
        fontSize: 18,
        fontWeight: FontWeight.w800,
        color: Theme.of(context).colorScheme.onSurface,
      ),
    );
  }
}

class _SurfaceCard extends StatelessWidget {
  const _SurfaceCard({required this.child});

  final Widget child;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    return Container(
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(color: theme.dividerColor),
        boxShadow: [
          BoxShadow(
            color: theme.brightness == Brightness.dark
                ? const Color(0x22000000)
                : const Color(0x100F172A),
            blurRadius: 20,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: child,
    );
  }
}

class _PreferenceTile extends StatelessWidget {
  const _PreferenceTile({
    required this.icon,
    required this.title,
    required this.subtitle,
    required this.value,
    required this.onChanged,
  });

  final IconData icon;
  final String title;
  final String subtitle;
  final bool value;
  final ValueChanged<bool> onChanged;

  @override
  Widget build(BuildContext context) {
    final titleColor = Theme.of(context).colorScheme.onSurface;
    final subtitleColor = Theme.of(
      context,
    ).textTheme.bodyMedium?.color?.withValues(alpha: 0.72);
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
      child: Row(
        children: [
          _LeadingIcon(icon: icon, background: const Color(0xFFEAF4FF)),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w800,
                    color: titleColor,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  subtitle,
                  style: TextStyle(
                    color: subtitleColor,
                    fontSize: 13,
                    height: 1.4,
                  ),
                ),
              ],
            ),
          ),
          Switch.adaptive(value: value, onChanged: onChanged),
        ],
      ),
    );
  }
}

class _ActionTile extends StatelessWidget {
  const _ActionTile({
    required this.icon,
    required this.title,
    required this.subtitle,
    required this.onTap,
  });

  final IconData icon;
  final String title;
  final String subtitle;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final titleColor = Theme.of(context).colorScheme.onSurface;
    final subtitleColor = Theme.of(
      context,
    ).textTheme.bodyMedium?.color?.withValues(alpha: 0.72);
    return ListTile(
      onTap: onTap,
      contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 8),
      leading: _LeadingIcon(icon: icon, background: const Color(0xFFF1F5F9)),
      title: Text(
        title,
        style: TextStyle(
          fontWeight: FontWeight.w800,
          fontSize: 16,
          color: titleColor,
        ),
      ),
      subtitle: Padding(
        padding: const EdgeInsets.only(top: 4),
        child: Text(
          subtitle,
          style: TextStyle(color: subtitleColor, height: 1.35),
        ),
      ),
      trailing: Icon(
        Icons.arrow_back_ios_new_rounded,
        size: 16,
        color: Theme.of(context).iconTheme.color?.withValues(alpha: 0.7),
      ),
    );
  }
}

class _StatusRow extends StatelessWidget {
  const _StatusRow({required this.label, required this.value, this.valueColor});

  final String label;
  final String value;
  final Color? valueColor;

  @override
  Widget build(BuildContext context) {
    final labelColor = Theme.of(
      context,
    ).textTheme.bodyMedium?.color?.withValues(alpha: 0.72);
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
      child: Row(
        children: [
          Expanded(
            child: Text(
              label,
              style: TextStyle(color: labelColor, fontWeight: FontWeight.w700),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              value,
              textAlign: TextAlign.end,
              style: TextStyle(
                color: valueColor ?? Theme.of(context).colorScheme.onSurface,
                fontWeight: FontWeight.w800,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _LeadingIcon extends StatelessWidget {
  const _LeadingIcon({required this.icon, required this.background});

  final IconData icon;
  final Color background;

  @override
  Widget build(BuildContext context) {
    final isDark = Theme.of(context).brightness == Brightness.dark;
    return Container(
      width: 46,
      height: 46,
      decoration: BoxDecoration(
        color: isDark ? background.withValues(alpha: 0.16) : background,
        borderRadius: BorderRadius.circular(16),
      ),
      child: Icon(icon, color: Theme.of(context).colorScheme.primary),
    );
  }
}

class _SectionDivider extends StatelessWidget {
  const _SectionDivider();

  @override
  Widget build(BuildContext context) {
    return Divider(height: 1, color: Theme.of(context).dividerColor);
  }
}

class _InfoChip extends StatelessWidget {
  const _InfoChip({
    required this.label,
    required this.background,
    required this.foreground,
  });

  final String label;
  final Color background;
  final Color foreground;

  @override
  Widget build(BuildContext context) {
    final isDark = Theme.of(context).brightness == Brightness.dark;
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
      decoration: BoxDecoration(
        color: isDark ? foreground.withValues(alpha: 0.14) : background,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(
        label,
        style: TextStyle(color: foreground, fontWeight: FontWeight.w700),
      ),
    );
  }
}
