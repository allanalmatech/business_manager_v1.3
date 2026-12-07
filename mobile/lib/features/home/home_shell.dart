import 'package:flutter/material.dart';

import '../../app.dart';
import '../../core/app_icons.dart';
import '../../core/theme.dart';
import '../../domain/models/catalog.dart';
import '../../widgets/glass.dart';
import '../products/products_screen.dart';
import '../sales/sales_screen.dart';
import '../sell/sell_screen.dart';
import '../settings/settings_screen.dart';
import 'dashboard_screen.dart';

/// The app is four places: sell, look something up, see what has been sold,
/// and settings. Anything deeper is reached from one of those, so nobody has
/// to learn a menu.
class HomeShell extends StatefulWidget {
  const HomeShell({super.key});

  @override
  State<HomeShell> createState() => _HomeShellState();
}

class _HomeShellState extends State<HomeShell> {
  int _index = 0;

  @override
  Widget build(BuildContext context) {
    final Session session = AppScope.of(context).session;
    final bool canSell = session.can('pos.create');

    final List<_Tab> tabs = <_Tab>[
      if (canSell) _Tab('Sell', AppIcons.pointOfSale, AppIcons.pointOfSale, const SellScreen()),
      _Tab('Today', AppIcons.insights, AppIcons.insights, const DashboardScreen()),
      _Tab('Products', AppIcons.inventory2, AppIcons.inventory2, const ProductsScreen()),
      _Tab('Sales', AppIcons.receiptLong, AppIcons.receiptLong, const SalesScreen()),
      _Tab('More', AppIcons.moreHoriz, AppIcons.moreHoriz, const SettingsScreen()),
    ];
    final int index = _index.clamp(0, tabs.length - 1);

    return Scaffold(
      // Keeps each tab's scroll position and the basket as you move about
      body: IndexedStack(index: index, children: tabs.map((_Tab t) => t.screen).toList()),
      bottomNavigationBar: DecoratedBox(
        decoration: BoxDecoration(
          border: Border(top: BorderSide(color: Glass.line(Theme.of(context).brightness))),
        ),
        child: NavigationBar(
          selectedIndex: index,
          onDestinationSelected: (int i) => setState(() => _index = i),
          destinations: tabs
              .map((_Tab t) => NavigationDestination(
                    icon: DuoIcon(t.icon),
                    selectedIcon: DuoIcon(t.activeIcon, gradient: true),
                    label: t.label,
                  ))
              .toList(),
        ),
      ),
    );
  }
}

class _Tab {
  const _Tab(this.label, this.icon, this.activeIcon, this.screen);

  final String label;
  final DuoIconData icon;
  final DuoIconData activeIcon;
  final Widget screen;
}
