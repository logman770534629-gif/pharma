import 'dart:async';

import 'package:flutter/material.dart';
import 'package:pharma/core/session/app_session.dart';
import 'package:pharma/core/models/violation_summary.dart';
import 'package:pharma/core/services/laravel_api_client.dart';
import 'package:pharma/features/home/pages/violation_detail_page.dart';

class ViolationsPage extends StatefulWidget {
  const ViolationsPage({super.key});

  @override
  State<ViolationsPage> createState() => _ViolationsPageState();
}

class _ViolationsPageState extends State<ViolationsPage> {
  final LaravelApiClient _apiClient = LaravelApiClient();
  final TextEditingController _searchController = TextEditingController();

  final List<_ViolationFilter> _filters = const [
    _ViolationFilter(label: 'الكل', value: 'all'),
    _ViolationFilter(label: 'بانتظار إجراء', value: 'pending'),
    _ViolationFilter(label: 'جاري التنفيذ', value: 'in_progress'),
    _ViolationFilter(label: 'مُنفّذة', value: 'done'),
    _ViolationFilter(label: 'ملغاة', value: 'cancelled'),
  ];

  List<ViolationSummary> _violations = const [];
  bool _isLoading = true;
  String? _errorMessage;
  String _searchQuery = '';
  String _selectedStatus = 'all';
  Timer? _searchDebounce;

  @override
  void initState() {
    super.initState();
    _loadViolations();
  }

  @override
  void dispose() {
    _searchDebounce?.cancel();
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _loadViolations() async {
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
      final violations = await _apiClient.fetchViolations(
        token: token,
        status: _selectedStatus,
        search: _searchQuery,
      );

      if (!mounted) {
        return;
      }

      setState(() {
        _violations = violations;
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
        _errorMessage = 'تعذر تحميل المخالفات: $error';
        _isLoading = false;
      });
    }
  }

  void _onSearchChanged(String value) {
    _searchDebounce?.cancel();

    _searchDebounce = Timer(const Duration(milliseconds: 400), () {
      final normalized = value.trim();
      if (normalized == _searchQuery) {
        return;
      }

      setState(() {
        _searchQuery = normalized;
      });
      _loadViolations();
    });
  }

  void _clearSearch() {
    _searchDebounce?.cancel();
    _searchController.clear();

    if (_searchQuery.isEmpty) {
      return;
    }

    setState(() {
      _searchQuery = '';
    });
    _loadViolations();
  }

  int _countByStatus(String status) {
    return _violations.where((violation) => violation.status == status).length;
  }

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final colorScheme = theme.colorScheme;

    return RefreshIndicator(
      onRefresh: _loadViolations,
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 96),
        children: [
          _ViolationsHeroCard(
            totalCount: _violations.length,
            pendingCount: _countByStatus('pending'),
            onAddPressed: () => _showSoonMessage('إضافة مخالفة'),
          ),
          const SizedBox(height: 18),
          TextField(
            controller: _searchController,
            textInputAction: TextInputAction.search,
            onChanged: _onSearchChanged,
            decoration: InputDecoration(
              hintText: 'ابحث برقم المخالفة أو نوعها أو اسم الصيدلية',
              prefixIcon: const Icon(Icons.search_rounded),
              suffixIcon: _searchController.text.isEmpty
                  ? null
                  : IconButton(
                      onPressed: _clearSearch,
                      icon: const Icon(Icons.close_rounded),
                    ),
            ),
          ),
          const SizedBox(height: 14),
          SizedBox(
            height: 152,
            child: ListView(
              scrollDirection: Axis.horizontal,
              children: [
                _SummaryCard(
                  title: 'بانتظار إجراء',
                  value: '${_countByStatus('pending')}',
                  icon: Icons.priority_high_rounded,
                  color: const Color(0xFFC62828),
                ),
                const SizedBox(width: 12),
                _SummaryCard(
                  title: 'جاري التنفيذ',
                  value: '${_countByStatus('in_progress')}',
                  icon: Icons.pending_actions_outlined,
                  color: const Color(0xFFEF6C00),
                ),
                const SizedBox(width: 12),
                _SummaryCard(
                  title: 'مُنفّذة',
                  value: '${_countByStatus('done')}',
                  icon: Icons.verified_outlined,
                  color: const Color(0xFF2E7D32),
                ),
              ],
            ),
          ),
          const SizedBox(height: 16),
          SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            child: Row(
              children: _filters.map((filter) {
                final isSelected = _selectedStatus == filter.value;
                return Padding(
                  padding: const EdgeInsets.only(left: 8),
                  child: FilterChip(
                    selected: isSelected,
                    showCheckmark: false,
                    selectedColor: colorScheme.primary,
                    backgroundColor: theme.brightness == Brightness.dark
                        ? const Color(0xFF162033)
                        : Colors.grey.shade200,
                    onSelected: (_) {
                      setState(() {
                        _selectedStatus = filter.value;
                      });
                      _loadViolations();
                    },
                    label: Text(
                      filter.label,
                      style: TextStyle(
                        color: isSelected
                            ? Colors.white
                            : colorScheme.onSurface,
                        fontWeight: FontWeight.w700,
                      ),
                    ),
                  ),
                );
              }).toList(),
            ),
          ),
          const SizedBox(height: 18),
          Row(
            children: [
              Expanded(
                child: Text(
                  'سجل المخالفات',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.w800,
                    color: colorScheme.onSurface,
                  ),
                ),
              ),
              Text(
                '${_violations.length} نتيجة',
                style: TextStyle(
                  color: theme.textTheme.bodyMedium?.color?.withValues(
                    alpha: 0.72,
                  ),
                  fontWeight: FontWeight.w700,
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          _buildBody(),
        ],
      ),
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Padding(
        padding: EdgeInsets.symmetric(vertical: 40),
        child: Center(child: CircularProgressIndicator()),
      );
    }

    if (_errorMessage != null) {
      return _ViolationsErrorState(
        message: _errorMessage!,
        onRetry: _loadViolations,
      );
    }

    if (_violations.isEmpty) {
      return _EmptyViolationsState(
        filterApplied: _selectedStatus != 'all' || _searchQuery.isNotEmpty,
      );
    }

    return Column(children: _violations.map(_buildViolationCard).toList());
  }

  Widget _buildViolationCard(ViolationSummary violation) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;
    final severityStyle = _severityStyle(violation.severity);
    final statusStyle = _statusStyle(violation.status);

    return Container(
      margin: const EdgeInsets.only(bottom: 12),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(color: theme.dividerColor),
        boxShadow: [
          BoxShadow(
            color: isDark ? const Color(0x22000000) : const Color(0x120F172A),
            blurRadius: 16,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(24),
          onTap: () {
            Navigator.of(context).push(
              MaterialPageRoute<void>(
                builder: (_) => ViolationDetailPage(violation: violation),
              ),
            );
          },
          child: Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            violation.typeName,
                            style: TextStyle(
                              fontSize: 18,
                              fontWeight: FontWeight.w800,
                              color: theme.colorScheme.onSurface,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            violation.violationNumber,
                            style: TextStyle(
                              color: theme.textTheme.bodyMedium?.color
                                  ?.withValues(alpha: 0.72),
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                        ],
                      ),
                    ),
                    Container(
                      width: 48,
                      height: 48,
                      decoration: BoxDecoration(
                        color: isDark
                            ? severityStyle.foreground.withValues(alpha: 0.14)
                            : severityStyle.background,
                        borderRadius: BorderRadius.circular(16),
                      ),
                      child: Icon(
                        severityStyle.icon,
                        color: severityStyle.foreground,
                      ),
                    ),
                  ],
                ),
                if ((violation.description ?? '').trim().isNotEmpty) ...[
                  const SizedBox(height: 14),
                  Text(
                    violation.description!,
                    style: TextStyle(
                      height: 1.45,
                      color: theme.textTheme.bodyMedium?.color?.withValues(
                        alpha: 0.8,
                      ),
                    ),
                  ),
                ],
                const SizedBox(height: 14),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: [
                    _MetaChip(
                      icon: Icons.local_pharmacy_outlined,
                      label: violation.pharmacyName,
                    ),
                    if (violation.createdAt != null)
                      _MetaChip(
                        icon: Icons.calendar_today_outlined,
                        label: _formatDate(violation.createdAt!),
                      ),
                    _StatusChip(
                      label: violation.severityLabel,
                      background: severityStyle.background,
                      foreground: severityStyle.foreground,
                    ),
                    _StatusChip(
                      label: violation.statusLabel,
                      background: statusStyle.background,
                      foreground: statusStyle.foreground,
                    ),
                  ],
                ),
                if ((violation.actionTaken ?? '').trim().isNotEmpty) ...[
                  const SizedBox(height: 10),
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
          ),
        ),
      ),
    );
  }

  _VisualTag _severityStyle(String severity) {
    switch (severity) {
      case 'high':
        return const _VisualTag(
          background: Color(0xFFFFE8E8),
          foreground: Color(0xFFC62828),
          icon: Icons.error_outline_rounded,
        );
      case 'medium':
        return const _VisualTag(
          background: Color(0xFFFFF1DE),
          foreground: Color(0xFFEF6C00),
          icon: Icons.warning_amber_rounded,
        );
      default:
        return const _VisualTag(
          background: Color(0xFFE8F3FF),
          foreground: Color(0xFF1565C0),
          icon: Icons.info_outline_rounded,
        );
    }
  }

  _VisualTag _statusStyle(String status) {
    switch (status) {
      case 'pending':
        return const _VisualTag(
          background: Color(0xFFFFE8E8),
          foreground: Color(0xFFC62828),
          icon: Icons.priority_high_rounded,
        );
      case 'in_progress':
        return const _VisualTag(
          background: Color(0xFFFFF1DE),
          foreground: Color(0xFFEF6C00),
          icon: Icons.pending_actions_outlined,
        );
      case 'done':
        return const _VisualTag(
          background: Color(0xFFE5F7EA),
          foreground: Color(0xFF2E7D32),
          icon: Icons.verified_outlined,
        );
      default:
        return const _VisualTag(
          background: Color(0xFFF1F5F9),
          foreground: Color(0xFF64748B),
          icon: Icons.block_outlined,
        );
    }
  }

  String _formatDate(DateTime date) {
    return '${date.year}/${date.month.toString().padLeft(2, '0')}/${date.day.toString().padLeft(2, '0')}';
  }

  void _showSoonMessage(String title) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(content: Text('$title ستكون متاحة في خطوة لاحقة.')),
    );
  }
}

class _ViolationsHeroCard extends StatelessWidget {
  const _ViolationsHeroCard({
    required this.totalCount,
    required this.pendingCount,
    required this.onAddPressed,
  });

  final int totalCount;
  final int pendingCount;
  final VoidCallback onAddPressed;

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        gradient: const LinearGradient(
          colors: [Color(0xFF7B1E3A), Color(0xFFA63D57), Color(0xFFD97C5F)],
          begin: Alignment.topRight,
          end: Alignment.bottomLeft,
        ),
        borderRadius: BorderRadius.circular(28),
        boxShadow: const [
          BoxShadow(
            color: Color(0x227B1E3A),
            blurRadius: 20,
            offset: Offset(0, 10),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const Text(
                      'المخالفات',
                      style: TextStyle(
                        color: Colors.white,
                        fontSize: 24,
                        fontWeight: FontWeight.w800,
                      ),
                    ),
                    const SizedBox(height: 8),
                    Text(
                      'تابع المخالفات المفتوحة ونظّم أولويات المتابعة للمفتش.',
                      style: TextStyle(
                        color: Colors.white.withValues(alpha: 0.82),
                        height: 1.4,
                      ),
                    ),
                  ],
                ),
              ),
              FilledButton.icon(
                onPressed: onAddPressed,
                style: FilledButton.styleFrom(
                  backgroundColor: Colors.white,
                  foregroundColor: const Color(0xFF7B1E3A),
                ),
                icon: const Icon(Icons.add_rounded),
                label: const Text('إضافة'),
              ),
            ],
          ),
          const SizedBox(height: 18),
          Wrap(
            spacing: 8,
            runSpacing: 8,
            children: [
              _HeroChip(icon: Icons.gavel_rounded, label: '$totalCount مخالفة'),
              _HeroChip(
                icon: Icons.priority_high_rounded,
                label: '$pendingCount بانتظار إجراء',
              ),
            ],
          ),
        ],
      ),
    );
  }
}

class _HeroChip extends StatelessWidget {
  const _HeroChip({required this.icon, required this.label});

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
          Icon(icon, color: Colors.white, size: 16),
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

class _SummaryCard extends StatelessWidget {
  const _SummaryCard({
    required this.title,
    required this.value,
    required this.icon,
    required this.color,
  });

  final String title;
  final String value;
  final IconData icon;
  final Color color;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;

    return Container(
      width: 152,
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(22),
        border: Border.all(color: color.withValues(alpha: 0.18)),
        boxShadow: [
          BoxShadow(
            color: isDark ? const Color(0x22000000) : const Color(0x100F172A),
            blurRadius: 14,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 38,
            height: 38,
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Icon(icon, color: color),
          ),
          const SizedBox(height: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisAlignment: MainAxisAlignment.end,
              children: [
                FittedBox(
                  fit: BoxFit.scaleDown,
                  alignment: Alignment.centerRight,
                  child: Text(
                    value,
                    style: TextStyle(
                      color: color,
                      fontSize: 24,
                      fontWeight: FontWeight.w800,
                    ),
                  ),
                ),
                const SizedBox(height: 6),
                Text(
                  title,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: TextStyle(
                    color: theme.textTheme.bodyMedium?.color?.withValues(
                      alpha: 0.72,
                    ),
                    fontWeight: FontWeight.w700,
                    fontSize: 13,
                    height: 1.2,
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _MetaChip extends StatelessWidget {
  const _MetaChip({required this.icon, required this.label});

  final IconData icon;
  final String label;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
      decoration: BoxDecoration(
        color: theme.brightness == Brightness.dark
            ? const Color(0xFF162033)
            : const Color(0xFFF3F6FB),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Icon(
            icon,
            size: 14,
            color: theme.iconTheme.color?.withValues(alpha: 0.78),
          ),
          const SizedBox(width: 6),
          Text(
            label,
            style: TextStyle(
              color: theme.textTheme.bodyMedium?.color?.withValues(alpha: 0.82),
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
        style: TextStyle(color: foreground, fontWeight: FontWeight.w800),
      ),
    );
  }
}

class _ViolationsErrorState extends StatelessWidget {
  const _ViolationsErrorState({required this.message, required this.onRetry});

  final String message;
  final VoidCallback onRetry;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(color: theme.dividerColor),
      ),
      child: Column(
        children: [
          Icon(
            Icons.cloud_off_rounded,
            size: 56,
            color: theme.iconTheme.color?.withValues(alpha: 0.6),
          ),
          const SizedBox(height: 14),
          Text(
            message,
            textAlign: TextAlign.center,
            style: TextStyle(
              color: theme.colorScheme.onSurface,
              fontWeight: FontWeight.w700,
            ),
          ),
          const SizedBox(height: 14),
          FilledButton(onPressed: onRetry, child: const Text('إعادة المحاولة')),
        ],
      ),
    );
  }
}

class _EmptyViolationsState extends StatelessWidget {
  const _EmptyViolationsState({required this.filterApplied});

  final bool filterApplied;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);

    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(24),
        border: Border.all(color: theme.dividerColor),
      ),
      child: Column(
        children: [
          Icon(
            Icons.check_circle_outline_rounded,
            size: 52,
            color: Colors.green.shade600,
          ),
          const SizedBox(height: 14),
          Text(
            filterApplied ? 'لا توجد نتائج مطابقة' : 'لا توجد مخالفات حالياً',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w800,
              color: theme.colorScheme.onSurface,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            filterApplied
                ? 'غيّر الفلتر أو عبارة البحث لعرض نتائج أخرى.'
                : 'بمجرد تسجيل مخالفة جديدة ستظهر هنا ضمن سجل المتابعة.',
            textAlign: TextAlign.center,
            style: TextStyle(
              height: 1.45,
              color: theme.textTheme.bodyMedium?.color?.withValues(alpha: 0.72),
            ),
          ),
        ],
      ),
    );
  }
}

class _ViolationFilter {
  const _ViolationFilter({required this.label, required this.value});

  final String label;
  final String value;
}

class _VisualTag {
  const _VisualTag({
    required this.background,
    required this.foreground,
    required this.icon,
  });

  final Color background;
  final Color foreground;
  final IconData icon;
}
