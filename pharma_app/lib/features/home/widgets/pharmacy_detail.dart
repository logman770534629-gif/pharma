import 'package:flutter/material.dart';
import 'package:pharma/core/session/app_session.dart';
import 'package:pharma/core/models/pharmacy_detail.dart';
import 'package:pharma/core/services/laravel_api_client.dart';
import 'package:pharma/features/pharmacies/pages/update_pharmacy.dart';

class PharmacyDetail extends StatefulWidget {
  const PharmacyDetail({super.key, required this.pharmacyId});

  final int pharmacyId;

  @override
  State<PharmacyDetail> createState() => _PharmacyDetailState();
}

class _PharmacyDetailState extends State<PharmacyDetail> {
  final LaravelApiClient _apiClient = LaravelApiClient();

  bool _isLoading = true;
  bool _hasChanges = false;
  String? _errorMessage;
  PharmacyDetailModel? _pharmacy;

  @override
  void initState() {
    super.initState();
    _loadPharmacy();
  }

  Future<void> _loadPharmacy() async {
    final token = AppSession.instance.token;
    if (token == null) {
      setState(() {
        _errorMessage = 'انتهت الجلسة، يرجى تسجيل الدخول من جديد.';
        _isLoading = false;
      });
      return;
    }

    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final pharmacy = await _apiClient.fetchPharmacyDetail(
        token: token,
        pharmacyId: widget.pharmacyId,
      );

      if (!mounted) {
        return;
      }

      setState(() {
        _pharmacy = pharmacy;
        _isLoading = false;
      });
    } on ApiException catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _errorMessage = error.message;
        _isLoading = false;
      });
    } catch (error) {
      if (!mounted) {
        return;
      }

      setState(() {
        _errorMessage = 'تعذر تحميل تفاصيل الصيدلية: $error';
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Directionality(
      textDirection: TextDirection.rtl,
      child: PopScope<bool>(
        canPop: false,
        onPopInvokedWithResult: (didPop, result) {
          if (didPop) {
            return;
          }

          Navigator.of(context).pop(_hasChanges);
        },
        child: Scaffold(
          backgroundColor: Theme.of(context).scaffoldBackgroundColor,
          body: _buildBody(context),
        ),
      ),
    );
  }

  Widget _buildBody(BuildContext context) {
    final theme = Theme.of(context);

    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_errorMessage != null) {
      return SafeArea(
        child: Center(
          child: Padding(
            padding: const EdgeInsets.all(24),
            child: Column(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(
                  Icons.cloud_off_rounded,
                  size: 72,
                  color: theme.iconTheme.color?.withValues(alpha: 0.55),
                ),
                const SizedBox(height: 16),
                Text(
                  _errorMessage!,
                  textAlign: TextAlign.center,
                  style: TextStyle(
                    fontSize: 16,
                    color: theme.colorScheme.onSurface,
                  ),
                ),
                const SizedBox(height: 16),
                FilledButton(
                  onPressed: _loadPharmacy,
                  child: const Text('إعادة المحاولة'),
                ),
              ],
            ),
          ),
        ),
      );
    }

    final pharmacy = _pharmacy!;
    final statusStyle = _statusStyle(pharmacy.license.statusLabel);

    return CustomScrollView(
      slivers: [
        SliverAppBar(
          expandedHeight: 248,
          pinned: true,
          elevation: 0,
          backgroundColor: const Color(0xFF0F4C81),
          actions: [
            PopupMenuButton<String>(
              onSelected: (value) {
                if (value == 'edit') {
                  Navigator.of(context).push<bool>(
                    MaterialPageRoute(
                      builder: (context) => UpdatePharmacy(pharmacy: pharmacy),
                    ),
                  ).then((updated) {
                    if (updated == true && mounted) {
                      setState(() {
                        _hasChanges = true;
                      });
                      _loadPharmacy();
                    }
                  });
                }
              },
              itemBuilder: (context) => const [
                PopupMenuItem<String>(
                  value: 'edit',
                  child: Row(
                    children: [
                      Icon(Icons.edit_outlined),
                      SizedBox(width: 10),
                      Text('تعديل'),
                    ],
                  ),
                ),
              ],
            ),
          ],
          flexibleSpace: FlexibleSpaceBar(
            titlePadding: const EdgeInsetsDirectional.only(
              start: 20,
              end: 20,
              bottom: 20,
            ),
            title: Text(
              pharmacy.name,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                fontWeight: FontWeight.w800,
                fontSize: 18,
                color: Colors.white,
              ),
            ),
            background: Container(
              decoration: const BoxDecoration(
                gradient: LinearGradient(
                  colors: [
                    Color(0xFF0F4C81),
                    Color(0xFF2B7BBB),
                    Color(0xFF8AD1E6),
                  ],
                  begin: Alignment.topRight,
                  end: Alignment.bottomLeft,
                ),
              ),
              child: SafeArea(
                child: Padding(
                  padding: const EdgeInsets.fromLTRB(20, 16, 20, 76),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Container(
                        padding: const EdgeInsets.symmetric(
                          horizontal: 12,
                          vertical: 8,
                        ),
                        decoration: BoxDecoration(
                          color: Colors.white.withValues(alpha: 0.16),
                          borderRadius: BorderRadius.circular(999),
                        ),
                        child: Text(
                          _addressLine(pharmacy),
                          maxLines: 1,
                          overflow: TextOverflow.ellipsis,
                          style: const TextStyle(
                            color: Colors.white,
                            fontWeight: FontWeight.w600,
                          ),
                        ),
                      ),
                      const Spacer(),
                      Row(
                        children: [
                          _HeroStat(
                            icon: Icons.local_pharmacy_outlined,
                            label: 'الحالة',
                            value: pharmacy.license.statusLabel,
                          ),
                          const SizedBox(width: 10),
                          _HeroStat(
                            icon: Icons.report_gmailerrorred_rounded,
                            label: 'المخالفات',
                            value: '${pharmacy.violationCount}',
                          ),
                          const SizedBox(width: 10),
                          _HeroStat(
                            icon: Icons.groups_2_outlined,
                            label: 'العاملون',
                            value: '${pharmacy.employees.length}',
                          ),
                        ],
                      ),
                    ],
                  ),
                ),
              ),
            ),
          ),
        ),
        SliverToBoxAdapter(
          child: Padding(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 28),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                _TopSummaryCard(
                  statusStyle: statusStyle,
                  statusLabel: pharmacy.license.statusLabel,
                  licenseNumber: pharmacy.license.number ?? 'غير متوفر',
                ),
                const SizedBox(height: 18),
                _SectionCard(
                  title: 'معلومات الترخيص',
                  icon: Icons.verified_user_outlined,
                  child: Column(
                    children: [
                      _InfoRow(
                        label: 'حالة الترخيص',
                        value: pharmacy.license.statusLabel,
                      ),
                      _InfoRow(
                        label: 'تاريخ الإصدار',
                        value: pharmacy.license.issueDate ?? 'غير محدد',
                      ),
                      _InfoRow(
                        label: 'تاريخ الانتهاء',
                        value: pharmacy.license.expiryDate ?? 'غير محدد',
                        isLast: true,
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 14),
                _SectionCard(
                  title: 'بيانات المالك',
                  icon: Icons.person_outline_rounded,
                  child: Column(
                    children: [
                      _InfoRow(label: 'الاسم', value: pharmacy.owner.name),
                      _InfoRow(
                        label: 'رقم الجوال',
                        value: pharmacy.owner.phone ?? 'غير محدد',
                      ),
                      _InfoRow(
                        label: 'المؤهل',
                        value: pharmacy.owner.qualification ?? 'غير محدد',
                      ),
                      _InfoRow(
                        label: 'المزاولة',
                        value: _practiceLabel(pharmacy.owner.practiceStatus),
                        isLast: true,
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 14),
                _SectionCard(
                  title: 'العاملون',
                  icon: Icons.groups_outlined,
                  child: pharmacy.employees.isEmpty
                      ? const _EmptySection(
                          message:
                              'لا يوجد عاملون مسجلون لهذه الصيدلية حتى الآن.',
                        )
                      : Column(
                          children: pharmacy.employees
                              .asMap()
                              .entries
                              .map(
                                (entry) => _EmployeeTile(
                                  employee: entry.value,
                                  isLast:
                                      entry.key ==
                                      pharmacy.employees.length - 1,
                                ),
                              )
                              .toList(),
                        ),
                ),
                const SizedBox(height: 14),
                _SectionCard(
                  title: 'المخالفات المسجلة',
                  icon: Icons.gavel_rounded,
                  child: pharmacy.violations.isEmpty
                      ? const _EmptySection(
                          message: 'لا توجد مخالفات مسجلة على هذه الصيدلية.',
                        )
                      : Column(
                          children: pharmacy.violations
                              .asMap()
                              .entries
                              .map(
                                (entry) => _ViolationTile(
                                  violation: entry.value,
                                  isLast:
                                      entry.key ==
                                      pharmacy.violations.length - 1,
                                ),
                              )
                              .toList(),
                        ),
                ),
                if ((pharmacy.notes ?? '').trim().isNotEmpty) ...[
                  const SizedBox(height: 14),
                  _SectionCard(
                    title: 'ملاحظات',
                    icon: Icons.sticky_note_2_outlined,
                    child: Text(
                      pharmacy.notes!,
                      style: TextStyle(
                        fontSize: 15,
                        height: 1.5,
                        color: theme.textTheme.bodyMedium?.color?.withValues(
                          alpha: 0.82,
                        ),
                      ),
                    ),
                  ),
                ],
              ],
            ),
          ),
        ),
      ],
    );
  }

  _StatusStyle _statusStyle(String statusLabel) {
    switch (statusLabel) {
      case 'مرخص':
        return const _StatusStyle(
          background: Color(0xFFE4F6E8),
          foreground: Color(0xFF177B39),
        );
      case 'قيد المعاملة':
        return const _StatusStyle(
          background: Color(0xFFFFF2D8),
          foreground: Color(0xFFC97B11),
        );
      case 'جديد':
        return const _StatusStyle(
          background: Color(0xFFE4F0FF),
          foreground: Color(0xFF215EC4),
        );
      default:
        return const _StatusStyle(
          background: Color(0xFFF0F2F5),
          foreground: Color(0xFF667085),
        );
    }
  }

  String _practiceLabel(String? value) {
    switch (value) {
      case 'exist':
        return 'يوجد';
      case 'none':
        return 'لا يوجد';
      default:
        return 'غير محدد';
    }
  }

  String _addressLine(PharmacyDetailModel pharmacy) {
    if (pharmacy.districtName == null || pharmacy.districtName!.isEmpty) {
      return pharmacy.address;
    }

    return '${pharmacy.districtName} - ${pharmacy.address}';
  }
}

class _StatusStyle {
  const _StatusStyle({required this.background, required this.foreground});

  final Color background;
  final Color foreground;
}

class _HeroStat extends StatelessWidget {
  const _HeroStat({
    required this.icon,
    required this.label,
    required this.value,
  });

  final IconData icon;
  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
        decoration: BoxDecoration(
          color: Colors.white.withValues(alpha: 0.14),
          borderRadius: BorderRadius.circular(20),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const SizedBox(height: 2),
            Icon(icon, color: Colors.white, size: 18),
            const SizedBox(height: 8),
            const SizedBox(height: 2),
            Text(
              label,
              style: const TextStyle(
                color: Colors.white70,
                fontSize: 11,
                fontWeight: FontWeight.w600,
              ),
            ),
            const SizedBox(height: 4),
            Text(
              value,
              maxLines: 1,
              overflow: TextOverflow.ellipsis,
              style: const TextStyle(
                color: Colors.white,
                fontSize: 15,
                fontWeight: FontWeight.w800,
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _TopSummaryCard extends StatelessWidget {
  const _TopSummaryCard({
    required this.statusStyle,
    required this.statusLabel,
    required this.licenseNumber,
  });

  final _StatusStyle statusStyle;
  final String statusLabel;
  final String licenseNumber;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;

    return Container(
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(color: theme.dividerColor),
        boxShadow: [
          BoxShadow(
            color: isDark ? const Color(0x22000000) : const Color(0x120F172A),
            blurRadius: 24,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: Row(
        children: [
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
            decoration: BoxDecoration(
              color: isDark
                  ? statusStyle.foreground.withValues(alpha: 0.16)
                  : statusStyle.background,
              borderRadius: BorderRadius.circular(999),
            ),
            child: Text(
              statusLabel,
              style: TextStyle(
                color: statusStyle.foreground,
                fontWeight: FontWeight.w800,
              ),
            ),
          ),
          const Spacer(),
          _MiniStat(label: 'رقم الترخيص', value: licenseNumber),
        ],
      ),
    );
  }
}

class _MiniStat extends StatelessWidget {
  const _MiniStat({required this.label, required this.value});

  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    return Column(
      crossAxisAlignment: CrossAxisAlignment.end,
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: 12,
            color: theme.textTheme.bodyMedium?.color?.withValues(alpha: 0.72),
            fontWeight: FontWeight.w700,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          value,
          style: TextStyle(
            fontSize: 14,
            color: theme.colorScheme.onSurface,
            fontWeight: FontWeight.w800,
          ),
        ),
      ],
    );
  }
}

class _SectionCard extends StatelessWidget {
  const _SectionCard({
    required this.title,
    required this.icon,
    required this.child,
  });

  final String title;
  final IconData icon;
  final Widget child;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(color: theme.dividerColor),
        boxShadow: [
          BoxShadow(
            color: isDark ? const Color(0x22000000) : const Color(0x0F0F172A),
            blurRadius: 20,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                width: 40,
                height: 40,
                decoration: BoxDecoration(
                  color: isDark
                      ? theme.colorScheme.primary.withValues(alpha: 0.14)
                      : const Color(0xFFEAF4FF),
                  borderRadius: BorderRadius.circular(14),
                ),
                child: Icon(icon, color: theme.colorScheme.primary),
              ),
              const SizedBox(width: 12),
              Text(
                title,
                style: TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.w800,
                  color: theme.colorScheme.onSurface,
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          child,
        ],
      ),
    );
  }
}

class _InfoRow extends StatelessWidget {
  const _InfoRow({
    required this.label,
    required this.value,
    this.isLast = false,
  });

  final String label;
  final String value;
  final bool isLast;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: EdgeInsets.only(bottom: isLast ? 0 : 12),
      margin: EdgeInsets.only(bottom: isLast ? 0 : 12),
      decoration: BoxDecoration(
        border: isLast
            ? null
            : Border(bottom: BorderSide(color: theme.dividerColor)),
      ),
      child: Row(
        children: [
          Expanded(
            child: Text(
              label,
              style: TextStyle(
                color: theme.textTheme.bodyMedium?.color?.withValues(
                  alpha: 0.72,
                ),
                fontWeight: FontWeight.w700,
              ),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              value,
              textAlign: TextAlign.end,
              style: TextStyle(
                color: theme.colorScheme.onSurface,
                fontWeight: FontWeight.w700,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _EmployeeTile extends StatelessWidget {
  const _EmployeeTile({required this.employee, required this.isLast});

  final PharmacyEmployee employee;
  final bool isLast;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;

    return Container(
      padding: EdgeInsets.only(bottom: isLast ? 0 : 12),
      margin: EdgeInsets.only(bottom: isLast ? 0 : 12),
      decoration: BoxDecoration(
        border: isLast
            ? null
            : Border(bottom: BorderSide(color: theme.dividerColor)),
      ),
      child: Row(
        children: [
          Container(
            width: 42,
            height: 42,
            decoration: BoxDecoration(
              color: isDark
                  ? theme.colorScheme.primary.withValues(alpha: 0.14)
                  : const Color(0xFFF1F7FF),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Icon(
              Icons.person_outline_rounded,
              color: theme.colorScheme.primary,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  employee.name,
                  style: TextStyle(
                    fontWeight: FontWeight.w800,
                    color: theme.colorScheme.onSurface,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  employee.qualification ?? 'بدون مؤهل مسجل',
                  style: TextStyle(
                    color: theme.textTheme.bodyMedium?.color?.withValues(
                      alpha: 0.72,
                    ),
                    fontSize: 13,
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(width: 12),
          Text(
            employee.phone ?? 'غير محدد',
            style: TextStyle(
              color: theme.colorScheme.onSurface,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
  }
}

class _ViolationTile extends StatelessWidget {
  const _ViolationTile({required this.violation, required this.isLast});

  final PharmacyViolation violation;
  final bool isLast;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;

    return Container(
      padding: EdgeInsets.only(bottom: isLast ? 0 : 14),
      margin: EdgeInsets.only(bottom: isLast ? 0 : 14),
      decoration: BoxDecoration(
        border: isLast
            ? null
            : Border(bottom: BorderSide(color: theme.dividerColor)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Text(
                  violation.typeName ?? 'مخالفة غير محددة',
                  style: TextStyle(
                    fontWeight: FontWeight.w800,
                    color: theme.colorScheme.onSurface,
                  ),
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(
                  horizontal: 10,
                  vertical: 6,
                ),
                decoration: BoxDecoration(
                  color: isDark
                      ? const Color(0xFFC96C14).withValues(alpha: 0.16)
                      : const Color(0xFFFFF4E8),
                  borderRadius: BorderRadius.circular(999),
                ),
                child: Text(
                  violation.statusLabel,
                  style: const TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w700,
                    color: Color(0xFFC96C14),
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 8),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              _TinyPill(
                icon: Icons.tag_rounded,
                label: violation.violationNumber ?? 'بدون رقم',
              ),
              _TinyPill(
                icon: Icons.priority_high_rounded,
                label: violation.severityLabel,
              ),
              if (violation.createdAt != null)
                _TinyPill(
                  icon: Icons.event_outlined,
                  label: _formatDate(violation.createdAt!),
                ),
            ],
          ),
          if ((violation.description ?? '').trim().isNotEmpty) ...[
            const SizedBox(height: 10),
            Text(
              violation.description!,
              style: TextStyle(
                color: theme.textTheme.bodyMedium?.color?.withValues(
                  alpha: 0.8,
                ),
                height: 1.45,
              ),
            ),
          ],
          if ((violation.actionTaken ?? '').trim().isNotEmpty) ...[
            const SizedBox(height: 8),
            Text(
              'الإجراء: ${violation.actionTaken}',
              style: TextStyle(
                color: theme.colorScheme.onSurface,
                fontWeight: FontWeight.w700,
              ),
            ),
          ],
        ],
      ),
    );
  }

  String _formatDate(DateTime date) {
    return '${date.year}-${date.month.toString().padLeft(2, '0')}-${date.day.toString().padLeft(2, '0')}';
  }
}

class _TinyPill extends StatelessWidget {
  const _TinyPill({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 7),
      decoration: BoxDecoration(
        color: theme.brightness == Brightness.dark
            ? const Color(0xFF162033)
            : const Color(0xFFF6F8FC),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(
            icon,
            size: 16,
            color: theme.iconTheme.color?.withValues(alpha: 0.78),
          ),
          const SizedBox(width: 6),
          Text(
            label,
            style: TextStyle(
              color: theme.textTheme.bodyMedium?.color?.withValues(alpha: 0.82),
              fontWeight: FontWeight.w700,
              fontSize: 12,
            ),
          ),
        ],
      ),
    );
  }
}

class _EmptySection extends StatelessWidget {
  const _EmptySection({required this.message});

  final String message;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: theme.brightness == Brightness.dark
            ? const Color(0xFF162033)
            : const Color(0xFFF8FAFC),
        borderRadius: BorderRadius.circular(18),
      ),
      child: Text(
        message,
        textAlign: TextAlign.center,
        style: TextStyle(
          color: theme.textTheme.bodyMedium?.color?.withValues(alpha: 0.72),
          fontWeight: FontWeight.w600,
          height: 1.5,
        ),
      ),
    );
  }
}
