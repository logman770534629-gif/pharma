import 'package:flutter/material.dart';
import 'package:pharma/core/models/violation_summary.dart';
import 'package:pharma/features/home/widgets/pharmacy_detail.dart';

class ViolationDetailPage extends StatelessWidget {
  const ViolationDetailPage({super.key, required this.violation});

  final ViolationSummary violation;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final colorScheme = theme.colorScheme;
    final isDark = theme.brightness == Brightness.dark;
    final severityStyle = _severityStyle(violation.severity);
    final statusStyle = _statusStyle(violation.status);

    return Directionality(
      textDirection: TextDirection.rtl,
      child: Scaffold(
        backgroundColor: theme.scaffoldBackgroundColor,
        body: CustomScrollView(
          slivers: [
            SliverAppBar(
              pinned: true,
              elevation: 0,
              backgroundColor: const Color(0xFF7B1E3A),
              title: const Text(
                'تفاصيل المخالفة',
                style: TextStyle(
                  color: Colors.white,
                  fontWeight: FontWeight.w800,
                ),
              ),
            ),
            SliverToBoxAdapter(
              child: Padding(
                padding: const EdgeInsets.fromLTRB(16, 16, 16, 32),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    _HeroHeaderCard(violation: violation),
                    const SizedBox(height: 18),
                    _HighlightStrip(
                      statusStyle: statusStyle,
                      severityStyle: severityStyle,
                      violation: violation,
                    ),
                    const SizedBox(height: 18),
                    Wrap(
                      spacing: 12,
                      runSpacing: 12,
                      children: [
                        _MetricCard(
                          icon: severityStyle.icon,
                          label: 'الشدة',
                          value: violation.severityLabel,
                        ),
                        _MetricCard(
                          icon: statusStyle.icon,
                          label: 'الحالة',
                          value: violation.statusLabel,
                        ),
                        _MetricCard(
                          icon: Icons.calendar_month_outlined,
                          label: 'التسجيل',
                          value: violation.createdAt != null
                              ? _formatDate(violation.createdAt!)
                              : 'غير محدد',
                        ),
                      ],
                    ),
                    const SizedBox(height: 18),
                    _SectionCard(
                      title: 'البيانات الأساسية',
                      icon: Icons.info_outline_rounded,
                      child: Column(
                        children: [
                          _InfoRow(
                            label: 'رقم المخالفة',
                            value: violation.violationNumber,
                          ),
                          _InfoRow(
                            label: 'الصيدلية',
                            value: violation.pharmacyName,
                          ),
                          _InfoRow(
                            label: 'نوع المخالفة',
                            value: violation.typeName,
                          ),
                          _InfoRow(
                            label: 'درجة الشدة',
                            value: violation.severityLabel,
                            accent: severityStyle.foreground,
                          ),
                          _InfoRow(
                            label: 'الحالة الحالية',
                            value: violation.statusLabel,
                            accent: statusStyle.foreground,
                          ),
                          _InfoRow(
                            label: 'تاريخ التسجيل',
                            value: violation.createdAt != null
                                ? _formatDate(violation.createdAt!)
                                : 'غير محدد',
                          ),
                          _InfoRow(
                            label: 'تاريخ الإغلاق',
                            value: violation.closedAt != null
                                ? _formatDate(violation.closedAt!)
                                : 'لم تغلق بعد',
                            isLast: true,
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 18),
                    _SectionCard(
                      title: 'وصف المخالفة',
                      icon: Icons.article_outlined,
                      child: Text(
                        (violation.description ?? '').trim().isEmpty
                            ? 'لا يوجد وصف تفصيلي مسجل لهذه المخالفة حتى الآن.'
                            : violation.description!,
                        style: TextStyle(
                          height: 1.7,
                          fontSize: 15,
                          color: colorScheme.onSurface,
                        ),
                      ),
                    ),
                    const SizedBox(height: 18),
                    _SectionCard(
                      title: 'الإجراء المتخذ',
                      icon: Icons.task_alt_rounded,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Container(
                            width: double.infinity,
                            padding: const EdgeInsets.all(16),
                            decoration: BoxDecoration(
                              color: isDark
                                  ? colorScheme.primary.withValues(alpha: 0.12)
                                  : const Color(0xFFF5F8FF),
                              borderRadius: BorderRadius.circular(18),
                            ),
                            child: Text(
                              (violation.actionTaken ?? '').trim().isEmpty
                                  ? 'لم يتم تسجيل إجراء تنفيذي على هذه المخالفة بعد.'
                                  : violation.actionTaken!,
                              style: TextStyle(
                                height: 1.6,
                                color: colorScheme.onSurface,
                                fontWeight: FontWeight.w600,
                              ),
                            ),
                          ),
                          const SizedBox(height: 14),
                          Wrap(
                            spacing: 10,
                            runSpacing: 10,
                            children: [
                              _TimelineChip(
                                icon: Icons.note_add_outlined,
                                label: violation.createdAt != null
                                    ? 'سُجلت بتاريخ ${_formatDate(violation.createdAt!)}'
                                    : 'سُجلت دون تاريخ واضح',
                              ),
                              _TimelineChip(
                                icon: violation.closedAt != null
                                    ? Icons.lock_clock_outlined
                                    : Icons.hourglass_bottom_rounded,
                                label: violation.closedAt != null
                                    ? 'أُغلقت بتاريخ ${_formatDate(violation.closedAt!)}'
                                    : 'ما زالت قيد المتابعة',
                              ),
                            ],
                          ),
                        ],
                      ),
                    ),
                    if (violation.pharmacyId != null) ...[
                      const SizedBox(height: 18),
                      _SectionCard(
                        title: 'الصيدلية المرتبطة',
                        icon: Icons.storefront_outlined,
                        child: Row(
                          children: [
                            Expanded(
                              child: Column(
                                crossAxisAlignment: CrossAxisAlignment.start,
                                children: [
                                  Text(
                                    violation.pharmacyName,
                                    style: TextStyle(
                                      fontSize: 17,
                                      fontWeight: FontWeight.w800,
                                      color: colorScheme.onSurface,
                                    ),
                                  ),
                                  const SizedBox(height: 6),
                                  Text(
                                    'يمكنك فتح ملف الصيدلية مباشرة لمراجعة الترخيص وبقية المخالفات.',
                                    style: TextStyle(
                                      height: 1.5,
                                      color: theme.textTheme.bodyMedium?.color
                                          ?.withValues(alpha: 0.74),
                                    ),
                                  ),
                                ],
                              ),
                            ),
                            const SizedBox(width: 12),
                            FilledButton.icon(
                              onPressed: () {
                                Navigator.of(context).push(
                                  MaterialPageRoute<void>(
                                    builder: (_) => PharmacyDetail(
                                      pharmacyId: violation.pharmacyId!,
                                    ),
                                  ),
                                );
                              },
                              icon: const Icon(Icons.arrow_forward_rounded),
                              label: const Text('فتح الصيدلية'),
                            ),
                          ],
                        ),
                      ),
                    ],
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  static _DetailVisualTag _severityStyle(String severity) {
    switch (severity) {
      case 'high':
        return const _DetailVisualTag(
          background: Color(0xFFFFE8E8),
          foreground: Color(0xFFC62828),
          icon: Icons.error_outline_rounded,
        );
      case 'medium':
        return const _DetailVisualTag(
          background: Color(0xFFFFF1DE),
          foreground: Color(0xFFEF6C00),
          icon: Icons.warning_amber_rounded,
        );
      default:
        return const _DetailVisualTag(
          background: Color(0xFFE8F3FF),
          foreground: Color(0xFF1565C0),
          icon: Icons.info_outline_rounded,
        );
    }
  }

  static _DetailVisualTag _statusStyle(String status) {
    switch (status) {
      case 'pending':
        return const _DetailVisualTag(
          background: Color(0xFFFFE8E8),
          foreground: Color(0xFFC62828),
          icon: Icons.priority_high_rounded,
        );
      case 'in_progress':
        return const _DetailVisualTag(
          background: Color(0xFFFFF1DE),
          foreground: Color(0xFFEF6C00),
          icon: Icons.pending_actions_outlined,
        );
      case 'done':
        return const _DetailVisualTag(
          background: Color(0xFFE5F7EA),
          foreground: Color(0xFF2E7D32),
          icon: Icons.verified_outlined,
        );
      default:
        return const _DetailVisualTag(
          background: Color(0xFFF1F5F9),
          foreground: Color(0xFF64748B),
          icon: Icons.block_outlined,
        );
    }
  }

  static String _formatDate(DateTime date) {
    return '${date.year}/${date.month.toString().padLeft(2, '0')}/${date.day.toString().padLeft(2, '0')}';
  }
}

class _HeroHeaderCard extends StatelessWidget {
  const _HeroHeaderCard({required this.violation});

  final ViolationSummary violation;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF611836), Color(0xFF9C365B), Color(0xFFE18364)],
          begin: Alignment.topRight,
          end: Alignment.bottomLeft,
        ),
        borderRadius: BorderRadius.circular(30),
        boxShadow: const [
          BoxShadow(
            color: Color(0x22611836),
            blurRadius: 20,
            offset: Offset(0, 10),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Wrap(
            spacing: 10,
            runSpacing: 10,
            children: [
              _GlassPill(
                icon: Icons.tag_rounded,
                label: violation.violationNumber,
              ),
              _GlassPill(
                icon: Icons.local_pharmacy_outlined,
                label: violation.pharmacyName,
              ),
            ],
          ),
          const SizedBox(height: 18),
          Text(
            violation.typeName,
            style: theme.textTheme.headlineSmall?.copyWith(
              color: Colors.white,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 10),
          Text(
            (violation.description ?? '').trim().isEmpty
                ? 'راجع بيانات المخالفة، حالتها، والإجراء المسجل عليها من مكان واحد.'
                : violation.description!,
            style: const TextStyle(
              color: Colors.white,
              height: 1.55,
              fontSize: 15,
            ),
          ),
        ],
      ),
    );
  }
}

class _HighlightStrip extends StatelessWidget {
  const _HighlightStrip({
    required this.statusStyle,
    required this.severityStyle,
    required this.violation,
  });

  final _DetailVisualTag statusStyle;
  final _DetailVisualTag severityStyle;
  final ViolationSummary violation;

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
            blurRadius: 18,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: Wrap(
        spacing: 10,
        runSpacing: 10,
        children: [
          _StatusChip(
            label: violation.statusLabel,
            background: statusStyle.background,
            foreground: statusStyle.foreground,
            icon: statusStyle.icon,
          ),
          _StatusChip(
            label: violation.severityLabel,
            background: severityStyle.background,
            foreground: severityStyle.foreground,
            icon: severityStyle.icon,
          ),
          if (violation.closedAt == null)
            const _NeutralChip(
              icon: Icons.track_changes_outlined,
              label: 'تحتاج متابعة ميدانية',
            )
          else
            const _NeutralChip(
              icon: Icons.check_circle_outline_rounded,
              label: 'تم إغلاق الحالة',
            ),
        ],
      ),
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
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(28),
        border: Border.all(color: theme.dividerColor),
        boxShadow: [
          BoxShadow(
            color: isDark ? const Color(0x22000000) : const Color(0x120F172A),
            blurRadius: 18,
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
                width: 48,
                height: 48,
                decoration: BoxDecoration(
                  color: theme.colorScheme.primary.withValues(alpha: 0.12),
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Icon(icon, color: theme.colorScheme.primary),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Text(
                  title,
                  style: TextStyle(
                    fontSize: 22,
                    fontWeight: FontWeight.w800,
                    color: theme.colorScheme.onSurface,
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 18),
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
    this.accent,
    this.isLast = false,
  });

  final String label;
  final String value;
  final Color? accent;
  final bool isLast;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: const EdgeInsets.symmetric(vertical: 14),
      decoration: BoxDecoration(
        border: isLast
            ? null
            : Border(
                bottom: BorderSide(
                  color: theme.dividerColor.withValues(alpha: 0.7),
                ),
              ),
      ),
      child: Row(
        children: [
          Expanded(
            child: Text(
              label,
              style: TextStyle(
                fontWeight: FontWeight.w700,
                color: theme.textTheme.bodyMedium?.color?.withValues(
                  alpha: 0.72,
                ),
              ),
            ),
          ),
          const SizedBox(width: 16),
          Flexible(
            child: Text(
              value,
              textAlign: TextAlign.end,
              style: TextStyle(
                fontSize: 15,
                fontWeight: FontWeight.w800,
                color: accent ?? theme.colorScheme.onSurface,
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _MetricCard extends StatelessWidget {
  const _MetricCard({
    required this.icon,
    required this.label,
    required this.value,
  });

  final IconData icon;
  final String label;
  final String value;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;

    return Container(
      width: 140,
      constraints: const BoxConstraints(minHeight: 108),
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(22),
        border: Border.all(color: theme.dividerColor),
        boxShadow: [
          BoxShadow(
            color: isDark ? const Color(0x22000000) : const Color(0x120F172A),
            blurRadius: 14,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(icon, color: theme.colorScheme.primary),
          const SizedBox(height: 14),
          Text(
            label,
            style: TextStyle(
              color: theme.textTheme.bodyMedium?.color?.withValues(alpha: 0.72),
              fontWeight: FontWeight.w700,
            ),
          ),
          const SizedBox(height: 6),
          Text(
            value,
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
            style: TextStyle(
              color: theme.colorScheme.onSurface,
              fontSize: 15,
              fontWeight: FontWeight.w800,
            ),
          ),
        ],
      ),
    );
  }
}

class _GlassPill extends StatelessWidget {
  const _GlassPill({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.14),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 18, color: Colors.white),
          const SizedBox(width: 8),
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

class _StatusChip extends StatelessWidget {
  const _StatusChip({
    required this.label,
    required this.background,
    required this.foreground,
    required this.icon,
  });

  final String label;
  final Color background;
  final Color foreground;
  final IconData icon;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
      decoration: BoxDecoration(
        color: background,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 18, color: foreground),
          const SizedBox(width: 8),
          Text(
            label,
            style: TextStyle(color: foreground, fontWeight: FontWeight.w800),
          ),
        ],
      ),
    );
  }
}

class _NeutralChip extends StatelessWidget {
  const _NeutralChip({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
      decoration: BoxDecoration(
        color: theme.brightness == Brightness.dark
            ? const Color(0xFF172133)
            : const Color(0xFFF4F7FB),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 18, color: theme.colorScheme.onSurface),
          const SizedBox(width: 8),
          Text(
            label,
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

class _TimelineChip extends StatelessWidget {
  const _TimelineChip({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 10),
      decoration: BoxDecoration(
        color: theme.colorScheme.primary.withValues(alpha: 0.08),
        borderRadius: BorderRadius.circular(18),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(icon, size: 18, color: theme.colorScheme.primary),
          const SizedBox(width: 8),
          Flexible(
            child: Text(
              label,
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

class _DetailVisualTag {
  const _DetailVisualTag({
    required this.background,
    required this.foreground,
    required this.icon,
  });

  final Color background;
  final Color foreground;
  final IconData icon;
}
