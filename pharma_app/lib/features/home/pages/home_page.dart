import 'dart:async';

import 'package:flutter/material.dart';
import 'package:pharma/core/session/app_session.dart';
import 'package:pharma/core/models/pharmacy_summary.dart';
import 'package:pharma/core/services/laravel_api_client.dart';
import 'package:pharma/features/home/pages/notification.dart';
import 'package:pharma/features/home/pages/settings.dart';
import 'package:pharma/features/home/pages/violations_page.dart';
import 'package:pharma/features/home/widgets/pharmacy_card.dart';
import 'package:pharma/features/home/widgets/pharmacy_detail.dart';
import 'package:pharma/features/pharmacies/pages/create_new_pharmacy.dart';

class HomePage extends StatefulWidget {
  const HomePage({super.key});

  @override
  State<HomePage> createState() => _HomePageState();
}

class _HomePageState extends State<HomePage> {
  int _currentIndex = 0;
  final GlobalKey<_InspectorDashboardPageState> _dashboardKey =
      GlobalKey<_InspectorDashboardPageState>();
  final GlobalKey<_PharmaciesPageState> _pharmaciesKey =
      GlobalKey<_PharmaciesPageState>();

  static const List<String> _titles = [
    'لوحة التحكم',
    'الصيدليات',
    'المخالفات',
    'التنبيهات',
    'الحساب',
  ];

  void _selectTab(int index) {
    setState(() {
      _currentIndex = index;
    });
  }

  Future<void> _openCreatePharmacy() async {
    final created = await Navigator.of(context).push<bool>(
      MaterialPageRoute(builder: (context) => const CreateNewPharmacy()),
    );

    if (created != true || !mounted) {
      return;
    }

    setState(() {
      _currentIndex = 1;
    });

    _refreshPharmacyPages();
  }

  void _refreshPharmacyPages() {
    _dashboardKey.currentState?.reloadOverview();
    _pharmaciesKey.currentState?.reloadPharmacies();
  }

  List<Widget> _buildPages() {
    return [
      _InspectorDashboardPage(
        key: _dashboardKey,
        onOpenPharmacies: () => _selectTab(1),
        onOpenCreatePharmacy: _openCreatePharmacy,
        onDataChanged: _refreshPharmacyPages,
      ),
      _PharmaciesPage(
        key: _pharmaciesKey,
        onDataChanged: _refreshPharmacyPages,
      ),
      const ViolationsPage(),
      const NotificationPage(),
      const SettingsPage(),
    ];
  }

  @override
  Widget build(BuildContext context) {
    final pages = _buildPages();

    return Directionality(
      textDirection: TextDirection.rtl,
      child: Scaffold(
        appBar: AppBar(title: Text(_titles[_currentIndex]), centerTitle: true),
        body: IndexedStack(index: _currentIndex, children: pages),
        floatingActionButton: _currentIndex == 1
            ? FloatingActionButton(
                backgroundColor: const Color(0xFF1E88E5),
                onPressed: _openCreatePharmacy,
                child: const Icon(Icons.add, color: Colors.white),
              )
            : null,
        floatingActionButtonLocation: FloatingActionButtonLocation.startFloat,
        bottomNavigationBar: BottomNavigationBar(
          currentIndex: _currentIndex,
          type: BottomNavigationBarType.fixed,
          selectedItemColor: const Color(0xFF1565C0),
          unselectedItemColor: Colors.grey,
          onTap: _selectTab,
          items: const [
            BottomNavigationBarItem(
              icon: Icon(Icons.space_dashboard_rounded),
              label: 'لوحة التحكم',
            ),
            BottomNavigationBarItem(
              icon: Icon(Icons.local_pharmacy_outlined),
              label: 'الصيدليات',
            ),
            BottomNavigationBarItem(
              icon: Icon(Icons.report_problem_outlined),
              label: 'المخالفات',
            ),
            BottomNavigationBarItem(
              icon: Icon(Icons.notifications_none_rounded),
              label: 'التنبيهات',
            ),
            BottomNavigationBarItem(
              icon: Icon(Icons.person_outline_rounded),
              label: 'الحساب',
            ),
          ],
        ),
      ),
    );
  }
}

class _InspectorDashboardPage extends StatefulWidget {
  const _InspectorDashboardPage({
    super.key,
    required this.onOpenPharmacies,
    required this.onOpenCreatePharmacy,
    required this.onDataChanged,
  });

  final VoidCallback onOpenPharmacies;
  final VoidCallback onOpenCreatePharmacy;
  final VoidCallback onDataChanged;

  @override
  State<_InspectorDashboardPage> createState() =>
      _InspectorDashboardPageState();
}

class _InspectorDashboardPageState extends State<_InspectorDashboardPage> {
  final LaravelApiClient _apiClient = LaravelApiClient();

  bool _isLoading = true;
  String? _errorMessage;
  List<PharmacySummary> _pharmacies = const [];

  @override
  void initState() {
    super.initState();
    _loadOverview();
  }

  Future<void> reloadOverview() => _loadOverview();

  Future<void> _loadOverview() async {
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
      final pharmacies = await _apiClient.fetchPharmacies(
        token: token,
        status: 'all',
      );

      if (!mounted) {
        return;
      }

      setState(() {
        _pharmacies = pharmacies;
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
        _errorMessage = 'تعذر تحميل لوحة التحكم: $error';
        _isLoading = false;
      });
    }
  }

  int _countStatus(String status) {
    return _pharmacies.where((pharmacy) => pharmacy.status == status).length;
  }

  List<PharmacySummary> _priorityPharmacies() {
    final sorted = _pharmacies.toList()
      ..sort((a, b) => _priorityScore(b).compareTo(_priorityScore(a)));

    return sorted
        .where(
          (pharmacy) =>
              pharmacy.status == 'expired' ||
              pharmacy.status == 'pending' ||
              pharmacy.violationCount > 0,
        )
        .take(4)
        .toList();
  }

  int _priorityScore(PharmacySummary pharmacy) {
    var score = pharmacy.violationCount;

    switch (pharmacy.status) {
      case 'expired':
        score += 100;
        break;
      case 'pending':
        score += 60;
        break;
      case 'new':
        score += 30;
        break;
    }

    return score;
  }

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_errorMessage != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.cloud_off_rounded, size: 72, color: Colors.grey),
              const SizedBox(height: 16),
              Text(
                _errorMessage!,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 16),
              FilledButton(
                onPressed: _loadOverview,
                child: const Text('إعادة المحاولة'),
              ),
            ],
          ),
        ),
      );
    }

    final currentUser = AppSession.instance.user;
    final activeCount = _countStatus('active');
    final pendingCount = _countStatus('pending');
    final expiredCount = _countStatus('expired');
    final urgentCount = _pharmacies
        .where(
          (pharmacy) =>
              pharmacy.status == 'expired' || pharmacy.violationCount > 0,
        )
        .length;
    final priorityPharmacies = _priorityPharmacies();

    return RefreshIndicator(
      onRefresh: _loadOverview,
      child: ListView(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 96),
        children: [
          Container(
            padding: const EdgeInsets.all(18),
            decoration: BoxDecoration(
              gradient: const LinearGradient(
                colors: [Color(0xFF0F4C81), Color(0xFF2B7BBB)],
                begin: Alignment.topRight,
                end: Alignment.bottomLeft,
              ),
              borderRadius: BorderRadius.circular(24),
              boxShadow: const [
                BoxShadow(
                  color: Color(0x220F4C81),
                  blurRadius: 18,
                  offset: Offset(0, 10),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  currentUser == null
                      ? 'مرحباً بك'
                      : 'مرحباً ${currentUser.name}',
                  style: const TextStyle(
                    color: Colors.white,
                    fontSize: 24,
                    fontWeight: FontWeight.w800,
                  ),
                ),
                const SizedBox(height: 8),
                const Text(
                  'ابدأ يومك من هنا: راجع الحالات العاجلة وافتح ملف الصيدلية بسرعة.',
                  style: TextStyle(color: Colors.white70, fontSize: 14),
                ),
              ],
            ),
          ),
          const SizedBox(height: 18),
          Text(
            'ملخص العمل',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w800,
              color: theme.colorScheme.onSurface,
            ),
          ),
          const SizedBox(height: 12),
          GridView(
            shrinkWrap: true,
            physics: const NeverScrollableScrollPhysics(),
            gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
              crossAxisCount: 2,
              crossAxisSpacing: 12,
              mainAxisSpacing: 12,
              mainAxisExtent: 150,
            ),
            children: [
              _DashboardStatCard(
                title: 'إجمالي الصيدليات',
                value: '${_pharmacies.length}',
                icon: Icons.storefront_outlined,
                color: const Color(0xFF1565C0),
              ),
              _DashboardStatCard(
                title: 'مرخصة',
                value: '$activeCount',
                icon: Icons.verified_outlined,
                color: const Color(0xFF2E7D32),
              ),
              _DashboardStatCard(
                title: 'قيد المعاملة',
                value: '$pendingCount',
                icon: Icons.pending_actions_outlined,
                color: const Color(0xFFEF6C00),
              ),
              _DashboardStatCard(
                title: 'تحتاج متابعة',
                value: '$urgentCount',
                icon: Icons.priority_high_rounded,
                color: expiredCount > 0
                    ? const Color(0xFFC62828)
                    : const Color(0xFF6A1B9A),
              ),
            ],
          ),
          const SizedBox(height: 18),
          Text(
            'وصول سريع',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w800,
              color: theme.colorScheme.onSurface,
            ),
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: _QuickActionCard(
                  title: 'فتح الصيدليات',
                  subtitle: 'بحث، تصفية، وفتح ملف الصيدلية',
                  icon: Icons.search_rounded,
                  color: const Color(0xFF1565C0),
                  onTap: widget.onOpenPharmacies,
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: _QuickActionCard(
                  title: 'إضافة صيدلية',
                  subtitle: 'إدخال صيدلية جديدة من التطبيق',
                  icon: Icons.add_business_outlined,
                  color: const Color(0xFF00897B),
                  onTap: widget.onOpenCreatePharmacy,
                ),
              ),
            ],
          ),
          const SizedBox(height: 22),
          Row(
            children: [
              Expanded(
                child: Text(
                  'حالات تحتاج متابعة',
                  style: TextStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.w800,
                    color: theme.colorScheme.onSurface,
                  ),
                ),
              ),
              TextButton.icon(
                onPressed: widget.onOpenPharmacies,
                icon: const Icon(Icons.arrow_back_ios_new_rounded, size: 16),
                label: const Text('عرض الكل'),
              ),
            ],
          ),
          if (priorityPharmacies.isEmpty)
            Container(
              padding: const EdgeInsets.all(20),
              decoration: BoxDecoration(
                color: theme.colorScheme.surface,
                borderRadius: BorderRadius.circular(20),
                border: Border.all(color: theme.dividerColor),
              ),
              child: Column(
                children: [
                  const Icon(
                    Icons.verified_user_outlined,
                    size: 40,
                    color: Color(0xFF2E7D32),
                  ),
                  const SizedBox(height: 10),
                  Text(
                    'لا توجد حالات عاجلة حالياً',
                    style: TextStyle(
                      fontWeight: FontWeight.w700,
                      fontSize: 16,
                      color: theme.colorScheme.onSurface,
                    ),
                  ),
                  const SizedBox(height: 6),
                  Text(
                    'كل شيء يبدو مستقراً، يمكنك مراجعة الصيدليات أو المخالفات من التبويبات السفلية.',
                    textAlign: TextAlign.center,
                    style: TextStyle(
                      color: theme.textTheme.bodyMedium?.color?.withValues(
                        alpha: 0.72,
                      ),
                    ),
                  ),
                ],
              ),
            )
          else
            ...priorityPharmacies.map((pharmacy) {
              return PharmacyCard(
                isActive: pharmacy.statusLabel,
                namepharmacy: pharmacy.name,
                addresspharmacy: _pharmacyAddress(pharmacy),
                violationCount: pharmacy.violationCount,
                onTap: () async {
                  final updated = await Navigator.of(context).push<bool>(
                    MaterialPageRoute(
                      builder: (context) =>
                          PharmacyDetail(pharmacyId: pharmacy.id),
                    ),
                  );

                  if (updated == true && mounted) {
                    widget.onDataChanged();
                  }
                },
              );
            }),
        ],
      ),
    );
  }
}

class _PharmaciesPage extends StatefulWidget {
  const _PharmaciesPage({
    super.key,
    required this.onDataChanged,
  });

  final VoidCallback onDataChanged;

  @override
  State<_PharmaciesPage> createState() => _PharmaciesPageState();
}

class _PharmaciesPageState extends State<_PharmaciesPage> {
  final LaravelApiClient _apiClient = LaravelApiClient();
  final TextEditingController _searchController = TextEditingController();

  final List<_StatusFilter> _filters = const [
    _StatusFilter(label: 'الكل', apiValue: 'all'),
    _StatusFilter(label: 'مرخص', apiValue: 'active'),
    _StatusFilter(label: 'قيد المعاملة', apiValue: 'pending'),
    _StatusFilter(label: 'جديد', apiValue: 'new'),
    _StatusFilter(label: 'منتهي', apiValue: 'expired'),
  ];

  String _selectedFilter = 'all';
  String _searchQuery = '';
  bool _isLoading = true;
  String? _errorMessage;
  List<PharmacySummary> _pharmacies = const [];
  Timer? _searchDebounce;

  @override
  void initState() {
    super.initState();
    _searchController.addListener(_handleSearchFieldChanged);
    _loadPharmacies();
  }

  Future<void> reloadPharmacies() => _loadPharmacies();

  @override
  void dispose() {
    _searchDebounce?.cancel();
    _searchController.removeListener(_handleSearchFieldChanged);
    _searchController.dispose();
    super.dispose();
  }

  void _handleSearchFieldChanged() {
    if (!mounted) {
      return;
    }

    setState(() {});
  }

  Future<void> _loadPharmacies() async {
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
      final pharmacies = await _apiClient.fetchPharmacies(
        token: token,
        status: _selectedFilter,
        search: _searchQuery,
      );

      if (!mounted) {
        return;
      }

      setState(() {
        _pharmacies = pharmacies;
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
        _errorMessage = 'تعذر تحميل الصيدليات: $error';
        _isLoading = false;
      });
    }
  }

  void _onSearchChanged(String value) {
    _searchDebounce?.cancel();

    _searchDebounce = Timer(const Duration(milliseconds: 400), () {
      final normalizedValue = value.trim();
      if (normalizedValue == _searchQuery) {
        return;
      }

      setState(() {
        _searchQuery = normalizedValue;
      });
      _loadPharmacies();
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
    _loadPharmacies();
  }

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;
    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.fromLTRB(12, 12, 12, 4),
          child: TextField(
            controller: _searchController,
            textInputAction: TextInputAction.search,
            onChanged: _onSearchChanged,
            onSubmitted: (value) {
              _searchDebounce?.cancel();
              final normalizedValue = value.trim();

              if (normalizedValue == _searchQuery) {
                return;
              }

              setState(() {
                _searchQuery = normalizedValue;
              });
              _loadPharmacies();
            },
            decoration: InputDecoration(
              hintText: 'ابحث باسم الصيدلية أو المالك أو العنوان',
              prefixIcon: const Icon(Icons.search_rounded),
              suffixIcon: _searchController.text.isEmpty
                  ? null
                  : IconButton(
                      onPressed: _clearSearch,
                      icon: const Icon(Icons.close_rounded),
                    ),
              filled: true,
              fillColor: theme.colorScheme.surface,
              border: OutlineInputBorder(
                borderRadius: BorderRadius.circular(18),
                borderSide: BorderSide.none,
              ),
              enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(18),
                borderSide: BorderSide(
                  color: isDark
                      ? theme.dividerColor
                      : Colors.blueGrey.withValues(alpha: 0.12),
                ),
              ),
            ),
          ),
        ),
        Padding(
          padding: const EdgeInsets.symmetric(vertical: 8),
          child: SingleChildScrollView(
            scrollDirection: Axis.horizontal,
            padding: const EdgeInsets.symmetric(horizontal: 12),
            child: Row(
              children: _filters.map((filter) {
                final isSelected = _selectedFilter == filter.apiValue;
                return Padding(
                  padding: const EdgeInsets.symmetric(horizontal: 4),
                  child: FilterChip(
                    label: Text(
                      filter.label,
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        fontSize: 15,
                        color: isSelected
                            ? Colors.white
                            : theme.colorScheme.onSurface,
                      ),
                    ),
                    selected: isSelected,
                    onSelected: (selected) {
                      if (!selected) {
                        return;
                      }

                      setState(() {
                        _selectedFilter = filter.apiValue;
                      });
                      _loadPharmacies();
                    },
                    selectedColor: Theme.of(context).primaryColor,
                    backgroundColor: isDark
                        ? const Color(0xFF162033)
                        : Colors.grey[200],
                    showCheckmark: false,
                  ),
                );
              }).toList(),
            ),
          ),
        ),
        Expanded(child: _buildBody()),
      ],
    );
  }

  Widget _buildBody() {
    if (_isLoading) {
      return const Center(child: CircularProgressIndicator());
    }

    if (_errorMessage != null) {
      return Center(
        child: Padding(
          padding: const EdgeInsets.all(24),
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              const Icon(Icons.cloud_off, size: 72, color: Colors.grey),
              const SizedBox(height: 16),
              Text(
                _errorMessage!,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 16),
              ),
              const SizedBox(height: 16),
              FilledButton(
                onPressed: _loadPharmacies,
                child: const Text('إعادة المحاولة'),
              ),
            ],
          ),
        ),
      );
    }

    if (_pharmacies.isEmpty) {
      return Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Icon(Icons.search_off, size: 80, color: Colors.grey[400]),
            const SizedBox(height: 16),
            const Text(
              'لا توجد نتائج',
              style: TextStyle(fontSize: 20, fontWeight: FontWeight.bold),
            ),
            if (_searchQuery.isNotEmpty) ...[
              const SizedBox(height: 8),
              Padding(
                padding: const EdgeInsets.symmetric(horizontal: 24),
                child: Text(
                  'لم نجد صيدلية مطابقة لعبارة "$_searchQuery"',
                  textAlign: TextAlign.center,
                  style: TextStyle(fontSize: 15, color: Colors.grey.shade600),
                ),
              ),
            ],
          ],
        ),
      );
    }

    return RefreshIndicator(
      onRefresh: _loadPharmacies,
      child: ListView.builder(
        physics: const AlwaysScrollableScrollPhysics(),
        padding: const EdgeInsets.only(bottom: 80),
        itemCount: _pharmacies.length,
        itemBuilder: (context, index) {
          final pharmacy = _pharmacies[index];

          return PharmacyCard(
            isActive: pharmacy.statusLabel,
            namepharmacy: pharmacy.name,
            addresspharmacy: _pharmacyAddress(pharmacy),
            violationCount: pharmacy.violationCount,
            onTap: () async {
              final updated = await Navigator.of(context).push<bool>(
                MaterialPageRoute(
                  builder: (context) => PharmacyDetail(pharmacyId: pharmacy.id),
                ),
              );

              if (updated == true && mounted) {
                widget.onDataChanged();
              }
            },
          );
        },
      ),
    );
  }
}

class _DashboardStatCard extends StatelessWidget {
  const _DashboardStatCard({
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
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: theme.colorScheme.surface,
        borderRadius: BorderRadius.circular(20),
        border: Border.all(color: color.withValues(alpha: 0.14)),
        boxShadow: [
          BoxShadow(
            color: isDark ? const Color(0x22000000) : const Color(0x0F0F172A),
            blurRadius: 12,
            offset: const Offset(0, 6),
          ),
        ],
      ),
      child: Column(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 42,
            height: 42,
            decoration: BoxDecoration(
              color: color.withValues(alpha: 0.12),
              borderRadius: BorderRadius.circular(14),
            ),
            child: Icon(icon, color: color),
          ),
          Text(
            value,
            style: TextStyle(
              color: color,
              fontWeight: FontWeight.w800,
              fontSize: 26,
            ),
          ),
          const SizedBox(height: 4),
          Text(
            title,
            maxLines: 2,
            overflow: TextOverflow.ellipsis,
            style: TextStyle(
              color: theme.textTheme.bodyMedium?.color?.withValues(alpha: 0.72),
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
  }
}

class _QuickActionCard extends StatelessWidget {
  const _QuickActionCard({
    required this.title,
    required this.subtitle,
    required this.icon,
    required this.color,
    required this.onTap,
  });

  final String title;
  final String subtitle;
  final IconData icon;
  final Color color;
  final VoidCallback onTap;

  @override
  Widget build(BuildContext context) {
    final theme = Theme.of(context);
    final isDark = theme.brightness == Brightness.dark;
    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(20),
        child: Ink(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            color: theme.colorScheme.surface,
            border: Border.all(color: color.withValues(alpha: 0.16)),
          ),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Container(
                width: 44,
                height: 44,
                decoration: BoxDecoration(
                  color: color.withValues(alpha: 0.12),
                  borderRadius: BorderRadius.circular(14),
                ),
                child: Icon(icon, color: color),
              ),
              const SizedBox(height: 14),
              Text(
                title,
                style: TextStyle(
                  fontWeight: FontWeight.w800,
                  fontSize: 16,
                  color: theme.colorScheme.onSurface,
                ),
              ),
              const SizedBox(height: 6),
              Text(
                subtitle,
                style: TextStyle(
                  color: theme.textTheme.bodyMedium?.color?.withValues(
                    alpha: isDark ? 0.78 : 0.72,
                  ),
                  height: 1.4,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }
}

class _StatusFilter {
  const _StatusFilter({required this.label, required this.apiValue});

  final String label;
  final String apiValue;
}

String _pharmacyAddress(PharmacySummary pharmacy) {
  if (pharmacy.districtName == null || pharmacy.districtName!.isEmpty) {
    return pharmacy.address;
  }

  return '${pharmacy.districtName} - ${pharmacy.address}';
}
