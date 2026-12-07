import 'package:flutter/material.dart';

import '../core/app_icons.dart';
import '../core/theme.dart';

/// A Phosphor duotone icon: a soft fill behind a crisp outline.
/// Drop-in for [Icon]: takes the same size and colour, and follows IconTheme.
/// With [gradient] true both layers take the accent gradient instead of a flat colour.
class DuoIcon extends StatelessWidget {
  const DuoIcon(this.icon, {super.key, this.size, this.color, this.gradient = false, this.semanticLabel});

  final DuoIconData icon;
  final double? size;
  final Color? color;
  final bool gradient;
  final String? semanticLabel;

  @override
  Widget build(BuildContext context) {
    final IconThemeData theme = IconTheme.of(context);
    final double s = size ?? theme.size ?? 24;
    final Color c = color ?? theme.color ?? Theme.of(context).colorScheme.onSurface;
    final IconData? fill = icon.fillData;

    Widget glyph = SizedBox(
      width: s,
      height: s,
      child: Stack(
        alignment: Alignment.center,
        children: <Widget>[
          if (fill != null) Icon(fill, size: s, color: c.withOpacity(.28)),
          Icon(icon.lineData, size: s, color: c, semanticLabel: semanticLabel),
        ],
      ),
    );
    if (gradient) {
      final LinearGradient g = AppGradients.of(context);
      glyph = ShaderMask(
        blendMode: BlendMode.srcIn,
        shaderCallback: (Rect r) => g.createShader(r),
        child: glyph,
      );
    }
    return glyph;
  }
}

/// The one strong action on a screen: the accent gradient, a lit top edge and
/// a soft coloured shadow. Same arguments as FilledButton(.icon).
class GradientButton extends StatelessWidget {
  const GradientButton({super.key, required this.onPressed, required this.label, this.icon});

  final VoidCallback? onPressed;
  final Widget label;
  final Widget? icon;

  @override
  Widget build(BuildContext context) {
    final ThemeData t = Theme.of(context);
    final bool enabled = onPressed != null;
    final Color fg = t.colorScheme.onPrimary;
    final ButtonStyle style = FilledButton.styleFrom(
      backgroundColor: Colors.transparent,
      disabledBackgroundColor: Colors.transparent,
      shadowColor: Colors.transparent,
      foregroundColor: fg,
      disabledForegroundColor: fg.withOpacity(.75),
    );
    final Widget button = icon == null
        ? FilledButton(onPressed: onPressed, style: style, child: label)
        : FilledButton.icon(onPressed: onPressed, style: style, icon: icon!, label: label);

    return AnimatedOpacity(
      duration: const Duration(milliseconds: 180),
      opacity: enabled ? 1 : .5,
      child: DecoratedBox(
        decoration: BoxDecoration(
          gradient: AppGradients.of(context),
          borderRadius: BorderRadius.circular(16),
          border: Border.all(color: Colors.white.withOpacity(.18)),
          boxShadow: enabled
              ? <BoxShadow>[
                  BoxShadow(color: t.colorScheme.primary.withOpacity(.38), blurRadius: 22, offset: const Offset(0, 10), spreadRadius: -8),
                ]
              : const <BoxShadow>[],
        ),
        child: button,
      ),
    );
  }
}

/// A square gradient button holding one icon (scan, add).
class GradientIconButton extends StatelessWidget {
  const GradientIconButton({super.key, required this.onPressed, required this.icon, this.size = 52, this.tooltip});

  final VoidCallback? onPressed;
  final DuoIconData icon;
  final double size;
  final String? tooltip;

  @override
  Widget build(BuildContext context) {
    final ThemeData t = Theme.of(context);
    final Widget box = DecoratedBox(
      decoration: BoxDecoration(
        gradient: AppGradients.of(context),
        borderRadius: BorderRadius.circular(16),
        boxShadow: <BoxShadow>[
          BoxShadow(color: t.colorScheme.primary.withOpacity(.35), blurRadius: 16, offset: const Offset(0, 8), spreadRadius: -6),
        ],
      ),
      child: Material(
        type: MaterialType.transparency,
        child: InkWell(
          onTap: onPressed,
          borderRadius: BorderRadius.circular(16),
          child: SizedBox(
            width: size,
            height: size,
            child: Center(child: DuoIcon(icon, color: t.colorScheme.onPrimary, size: size * .46)),
          ),
        ),
      ),
    );
    return tooltip == null ? box : Tooltip(message: tooltip!, child: box);
  }
}

/// A frosted panel: translucent fill, hairline edge lit along the top.
class GlassPanel extends StatelessWidget {
  const GlassPanel({super.key, required this.child, this.padding, this.radius = 20, this.strong = false, this.margin});

  final Widget child;
  final EdgeInsetsGeometry? padding;
  final EdgeInsetsGeometry? margin;
  final double radius;
  final bool strong;

  @override
  Widget build(BuildContext context) {
    final Brightness b = Theme.of(context).brightness;
    return Container(
      margin: margin,
      padding: padding,
      decoration: BoxDecoration(
        color: strong ? Glass.strong(b) : Glass.fill(b),
        borderRadius: BorderRadius.circular(radius),
        border: Border.all(color: Glass.edge(b)),
        boxShadow: <BoxShadow>[
          BoxShadow(
            color: Colors.black.withOpacity(b == Brightness.dark ? .35 : .08),
            blurRadius: 30,
            offset: const Offset(0, 14),
            spreadRadius: -18,
          ),
        ],
      ),
      child: child,
    );
  }
}

/// A small rounded tile with the accent gradient behind a white icon.
class IconTile extends StatelessWidget {
  const IconTile(this.icon, {super.key, this.size = 36});

  final DuoIconData icon;
  final double size;

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        gradient: AppGradients.of(context),
        borderRadius: BorderRadius.circular(size * .32),
        border: Border.all(color: Colors.white.withOpacity(.18)),
      ),
      alignment: Alignment.center,
      child: DuoIcon(icon, color: Theme.of(context).colorScheme.onPrimary, size: size * .56),
    );
  }
}
