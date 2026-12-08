<small>Piwik\Plugin\</small>

ThemeStyles
===========

Holds the theme variables.

Properties
----------

This class defines the following properties:

- [`$fontFamilyBase`](#$fontfamilybase) &mdash; Font family used for the text of the user interface.
- [`$colorBrand`](#$colorbrand) &mdash; Brand color, used for primary buttons and highlights.
- [`$colorBrandContrast`](#$colorbrandcontrast) &mdash; Color of text and icons placed on top of $colorBrand.
- [`$colorSuccess`](#$colorsuccess) &mdash; Semantic "all is fine / success / positive" green.
- [`$colorWarning`](#$colorwarning) &mdash; Semantic "needs attention / not yet fatal" amber, the counterpart to $colorSuccess.
- [`$colorDanger`](#$colordanger) &mdash; Semantic "this has failed / is blocking" red, completing $colorSuccess and $colorWarning.
- [`$colorPositive`](#$colorpositive) &mdash; Something that reads as positive, such as a rising metric in an evolution, a trend or a sparkline maximum.
- [`$colorNegative`](#$colornegative) &mdash; Something that reads as negative, such as a falling metric in an evolution, a trend or a sparkline minimum.
- [`$colorNeutral`](#$colorneutral) &mdash; Something that reads as neither positive nor negative, such as an unchanged metric in an evolution or a trend.
- [`$colorFocusRing`](#$colorfocusring) &mdash; Color of the focus outline of interactive elements.
- [`$colorFocusRingAlternative`](#$colorfocusringalternative) &mdash; Alternative focus outline color; core uses it in the top navigation bar (also as hover color) and for linked sparkline cards.
- [`$colorTextHighContrast`](#$colortexthighcontrast) &mdash; Text color with the highest contrast against the page background.
- [`$colorText`](#$colortext) &mdash; Default text color.
- [`$colorTextContrast`](#$colortextcontrast) &mdash; Secondary text color, slightly softer than $colorText.
- [`$colorTextLight`](#$colortextlight) &mdash; Lighter text color, for secondary text.
- [`$colorTextLighter`](#$colortextlighter) &mdash; Lightest regular text color, for tertiary text such as hints and captions.
- [`$colorTextOnDisabled`](#$colortextondisabled) &mdash; Text color for text placed on a disabled element.
- [`$colorTextPlaceholder`](#$colortextplaceholder) &mdash; Text color of input placeholders.
- [`$colorTextInvert`](#$colortextinvert) &mdash; Inverted text color: light in light mode and dark in dark mode.
- [`$colorTextInvertContrast`](#$colortextinvertcontrast) &mdash; Higher contrast variant of $colorTextInvert.
- [`$colorTextInvertLight`](#$colortextinvertlight) &mdash; Lighter variant of $colorTextInvert; not used by core stylesheets.
- [`$colorTextDisabled`](#$colortextdisabled) &mdash; Text color of disabled elements.
- [`$colorLink`](#$colorlink) &mdash; Color of links.
- [`$colorTextBrand`](#$colortextbrand) &mdash; Text sitting on $colorBackgroundBrandTinyContrast or $colorBackgroundBrandLowContrast, where $colorBrand itself does not reach the required contrast ratio.
- [`$colorBaseSeries`](#$colorbaseseries) &mdash; Exposed to themes as the LESS variable `@theme-color-base-series`; not used by core stylesheets.
- [`$colorHeadlineAlternative`](#$colorheadlinealternative) &mdash; Alternative color for headlines.
- [`$colorHeaderBackground`](#$colorheaderbackground) &mdash; Background color of the page header.
- [`$colorHeaderText`](#$colorheadertext) &mdash; Text color of the page header.
- [`$colorMenuContrastText`](#$colormenucontrasttext) &mdash; Color of the menu dropdown caret.
- [`$colorMenuContrastTextSelected`](#$colormenucontrasttextselected) &mdash; Not used by core stylesheets.
- [`$colorMenuContrastTextActive`](#$colormenucontrasttextactive) &mdash; Accent color of hovered, focused and active elements.
- [`$colorMenuContrastBackgroundHover`](#$colormenucontrastbackgroundhover) &mdash; Hover and focus background of rows on the navigation surface.
- [`$colorMenuContrastBackground`](#$colormenucontrastbackground) &mdash; Background color of the navigation surface.
- [`$colorWidgetExportedBackgroundBase`](#$colorwidgetexportedbackgroundbase) &mdash; Page background color of exported and embedded widgets.
- [`$colorWidgetTitleText`](#$colorwidgettitletext) &mdash; Text color of the widget and report header strip.
- [`$colorWidgetTitleBackground`](#$colorwidgettitlebackground) &mdash; Background color of the widget and report header strip.
- [`$colorBackgroundBase`](#$colorbackgroundbase) &mdash; Background color of the page.
- [`$colorBackgroundTinyContrast`](#$colorbackgroundtinycontrast) &mdash; Background color that differs only slightly from the surface it is placed on.
- [`$colorBackgroundLowContrast`](#$colorbackgroundlowcontrast) &mdash; Background color with a low contrast to the surface it is placed on.
- [`$colorBackgroundContrast`](#$colorbackgroundcontrast) &mdash; Background color of elevated surfaces such as cards and panels.
- [`$colorBackgroundHighContrast`](#$colorbackgroundhighcontrast) &mdash; Color with a high contrast to the page background; core uses it eg for chart grid borders.
- [`$colorBackgroundDisabled`](#$colorbackgrounddisabled) &mdash; Background color of disabled elements.
- [`$colorBackgroundBrandTinyContrast`](#$colorbackgroundbrandtinycontrast) &mdash; Brand-tinted surfaces, for panels and chips that should read as part of the product rather than as neutral chrome.
- [`$colorBackgroundBrandLowContrast`](#$colorbackgroundbrandlowcontrast) &mdash; Brand-tinted background with a higher contrast than $colorBackgroundBrandTinyContrast.
- [`$colorBorderLight`](#$colorborderlight) &mdash; Border color used for some separators and input outlines.
- [`$colorBorderBrand`](#$colorborderbrand) &mdash; Brand-tinted border, the counterpart to $colorBorder for elements drawn on a brand-tinted surface.
- [`$colorBorder`](#$colorborder) &mdash; Default border, for dividers and the outlines of cards, inputs and panels.
- [`$colorBorderAlternative`](#$colorborderalternative) &mdash; Not used by core stylesheets.
- [`$colorBoxShadow`](#$colorboxshadow) &mdash; Color of box shadows.
- [`$shadowOverlay`](#$shadowoverlay) &mdash; Box shadow of overlays such as dropdown panels, menus and cards.
- [`$colorCode`](#$colorcode) &mdash; Text color of code blocks, also the hover background of the period selector options.
- [`$colorCodeBackground`](#$colorcodebackground) &mdash; Background color of code blocks.
- [`$colorWidgetBackground`](#$colorwidgetbackground) &mdash; Background color of elevated content surfaces.
- [`$colorWidgetBorder`](#$colorwidgetborder) &mdash; Not used by core stylesheets.
- [`$filterOnIllustration`](#$filteronillustration) &mdash; CSS filter applied to illustrations, to adapt them to the theme mode.

<a name="$fontfamilybase" id="$fontfamilybase"></a>
<a name="fontFamilyBase" id="fontFamilyBase"></a>
### `$fontFamilyBase`

Font family used for the text of the user interface.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbrand" id="$colorbrand"></a>
<a name="colorBrand" id="colorBrand"></a>
### `$colorBrand`

Brand color, used for primary buttons and highlights.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbrandcontrast" id="$colorbrandcontrast"></a>
<a name="colorBrandContrast" id="colorBrandContrast"></a>
### `$colorBrandContrast`

Color of text and icons placed on top of $colorBrand.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorsuccess" id="$colorsuccess"></a>
<a name="colorSuccess" id="colorSuccess"></a>
### `$colorSuccess`

Semantic "all is fine / success / positive" green. Kept theme-independent from
$colorBrand so that success states stay green even when a theme overrides the brand.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorwarning" id="$colorwarning"></a>
<a name="colorWarning" id="colorWarning"></a>
### `$colorWarning`

Since Matomo Matomo

Semantic "needs attention / not yet fatal" amber, the counterpart to $colorSuccess. Kept
theme-independent from $colorBrand for the same reason.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colordanger" id="$colordanger"></a>
<a name="colorDanger" id="colorDanger"></a>
### `$colorDanger`

Since Matomo Matomo

Semantic "this has failed / is blocking" red, completing $colorSuccess and $colorWarning.

Kept theme-independent from $colorBrand for the same reason, and a pair rather than
the flat @color-red-matomo it replaces, which does not reach 4.5:1 on a dark background.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorpositive" id="$colorpositive"></a>
<a name="colorPositive" id="colorPositive"></a>
### `$colorPositive`

Since Matomo Matomo

Something that reads as positive, such as a rising metric in an evolution, a trend or a
sparkline maximum. Unlike $colorSuccess, it does not say that an operation succeeded.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colornegative" id="$colornegative"></a>
<a name="colorNegative" id="colorNegative"></a>
### `$colorNegative`

Since Matomo Matomo

Something that reads as negative, such as a falling metric in an evolution, a trend or a
sparkline minimum. Unlike $colorDanger, it does not say that something failed.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorneutral" id="$colorneutral"></a>
<a name="colorNeutral" id="colorNeutral"></a>
### `$colorNeutral`

Since Matomo Matomo

Something that reads as neither positive nor negative, such as an unchanged metric in an
evolution or a trend. Defaults to the core value of $colorTextLighter; a theme that changes that
property must set this one too.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorfocusring" id="$colorfocusring"></a>
<a name="colorFocusRing" id="colorFocusRing"></a>
### `$colorFocusRing`

Color of the focus outline of interactive elements.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorfocusringalternative" id="$colorfocusringalternative"></a>
<a name="colorFocusRingAlternative" id="colorFocusRingAlternative"></a>
### `$colorFocusRingAlternative`

Alternative focus outline color; core uses it in the top navigation bar (also as hover color) and for linked
sparkline cards.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortexthighcontrast" id="$colortexthighcontrast"></a>
<a name="colorTextHighContrast" id="colorTextHighContrast"></a>
### `$colorTextHighContrast`

Text color with the highest contrast against the page background.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortext" id="$colortext"></a>
<a name="colorText" id="colorText"></a>
### `$colorText`

Default text color.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextcontrast" id="$colortextcontrast"></a>
<a name="colorTextContrast" id="colorTextContrast"></a>
### `$colorTextContrast`

Secondary text color, slightly softer than $colorText.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextlight" id="$colortextlight"></a>
<a name="colorTextLight" id="colorTextLight"></a>
### `$colorTextLight`

Lighter text color, for secondary text.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextlighter" id="$colortextlighter"></a>
<a name="colorTextLighter" id="colorTextLighter"></a>
### `$colorTextLighter`

Lightest regular text color, for tertiary text such as hints and captions.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextondisabled" id="$colortextondisabled"></a>
<a name="colorTextOnDisabled" id="colorTextOnDisabled"></a>
### `$colorTextOnDisabled`

Text color for text placed on a disabled element.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextplaceholder" id="$colortextplaceholder"></a>
<a name="colorTextPlaceholder" id="colorTextPlaceholder"></a>
### `$colorTextPlaceholder`

Since Matomo Matomo

Text color of input placeholders.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextinvert" id="$colortextinvert"></a>
<a name="colorTextInvert" id="colorTextInvert"></a>
### `$colorTextInvert`

Inverted text color: light in light mode and dark in dark mode.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextinvertcontrast" id="$colortextinvertcontrast"></a>
<a name="colorTextInvertContrast" id="colorTextInvertContrast"></a>
### `$colorTextInvertContrast`

Higher contrast variant of $colorTextInvert.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextinvertlight" id="$colortextinvertlight"></a>
<a name="colorTextInvertLight" id="colorTextInvertLight"></a>
### `$colorTextInvertLight`

Lighter variant of $colorTextInvert; not used by core stylesheets.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextdisabled" id="$colortextdisabled"></a>
<a name="colorTextDisabled" id="colorTextDisabled"></a>
### `$colorTextDisabled`

Text color of disabled elements.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorlink" id="$colorlink"></a>
<a name="colorLink" id="colorLink"></a>
### `$colorLink`

Color of links.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colortextbrand" id="$colortextbrand"></a>
<a name="colorTextBrand" id="colorTextBrand"></a>
### `$colorTextBrand`

Since Matomo Matomo

Text sitting on $colorBackgroundBrandTinyContrast or $colorBackgroundBrandLowContrast, where
$colorBrand itself does not reach the required contrast ratio.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbaseseries" id="$colorbaseseries"></a>
<a name="colorBaseSeries" id="colorBaseSeries"></a>
### `$colorBaseSeries`

Exposed to themes as the LESS variable `@theme-color-base-series`; not used by core stylesheets.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorheadlinealternative" id="$colorheadlinealternative"></a>
<a name="colorHeadlineAlternative" id="colorHeadlineAlternative"></a>
### `$colorHeadlineAlternative`

Alternative color for headlines.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorheaderbackground" id="$colorheaderbackground"></a>
<a name="colorHeaderBackground" id="colorHeaderBackground"></a>
### `$colorHeaderBackground`

Background color of the page header. Defaults to the core value of $colorBackgroundContrast; a theme
that changes that property must set this one too.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorheadertext" id="$colorheadertext"></a>
<a name="colorHeaderText" id="colorHeaderText"></a>
### `$colorHeaderText`

Text color of the page header. Defaults to the core value of $colorTextLighter; a theme that changes
that property must set this one too.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colormenucontrasttext" id="$colormenucontrasttext"></a>
<a name="colorMenuContrastText" id="colorMenuContrastText"></a>
### `$colorMenuContrastText`

Color of the menu dropdown caret.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colormenucontrasttextselected" id="$colormenucontrasttextselected"></a>
<a name="colorMenuContrastTextSelected" id="colorMenuContrastTextSelected"></a>
### `$colorMenuContrastTextSelected`

Not used by core stylesheets.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colormenucontrasttextactive" id="$colormenucontrasttextactive"></a>
<a name="colorMenuContrastTextActive" id="colorMenuContrastTextActive"></a>
### `$colorMenuContrastTextActive`

Accent color of hovered, focused and active elements.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colormenucontrastbackgroundhover" id="$colormenucontrastbackgroundhover"></a>
<a name="colorMenuContrastBackgroundHover" id="colorMenuContrastBackgroundHover"></a>
### `$colorMenuContrastBackgroundHover`

Hover and focus background of rows on the navigation surface.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colormenucontrastbackground" id="$colormenucontrastbackground"></a>
<a name="colorMenuContrastBackground" id="colorMenuContrastBackground"></a>
### `$colorMenuContrastBackground`

Background color of the navigation surface.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorwidgetexportedbackgroundbase" id="$colorwidgetexportedbackgroundbase"></a>
<a name="colorWidgetExportedBackgroundBase" id="colorWidgetExportedBackgroundBase"></a>
### `$colorWidgetExportedBackgroundBase`

Page background color of exported and embedded widgets.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorwidgettitletext" id="$colorwidgettitletext"></a>
<a name="colorWidgetTitleText" id="colorWidgetTitleText"></a>
### `$colorWidgetTitleText`

Text color of the widget and report header strip.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorwidgettitlebackground" id="$colorwidgettitlebackground"></a>
<a name="colorWidgetTitleBackground" id="colorWidgetTitleBackground"></a>
### `$colorWidgetTitleBackground`

Background color of the widget and report header strip.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgroundbase" id="$colorbackgroundbase"></a>
<a name="colorBackgroundBase" id="colorBackgroundBase"></a>
### `$colorBackgroundBase`

Background color of the page.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgroundtinycontrast" id="$colorbackgroundtinycontrast"></a>
<a name="colorBackgroundTinyContrast" id="colorBackgroundTinyContrast"></a>
### `$colorBackgroundTinyContrast`

Background color that differs only slightly from the surface it is placed on.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgroundlowcontrast" id="$colorbackgroundlowcontrast"></a>
<a name="colorBackgroundLowContrast" id="colorBackgroundLowContrast"></a>
### `$colorBackgroundLowContrast`

Background color with a low contrast to the surface it is placed on.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgroundcontrast" id="$colorbackgroundcontrast"></a>
<a name="colorBackgroundContrast" id="colorBackgroundContrast"></a>
### `$colorBackgroundContrast`

Background color of elevated surfaces such as cards and panels.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgroundhighcontrast" id="$colorbackgroundhighcontrast"></a>
<a name="colorBackgroundHighContrast" id="colorBackgroundHighContrast"></a>
### `$colorBackgroundHighContrast`

Color with a high contrast to the page background; core uses it eg for chart grid borders.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgrounddisabled" id="$colorbackgrounddisabled"></a>
<a name="colorBackgroundDisabled" id="colorBackgroundDisabled"></a>
### `$colorBackgroundDisabled`

Background color of disabled elements.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgroundbrandtinycontrast" id="$colorbackgroundbrandtinycontrast"></a>
<a name="colorBackgroundBrandTinyContrast" id="colorBackgroundBrandTinyContrast"></a>
### `$colorBackgroundBrandTinyContrast`

Since Matomo Matomo

Brand-tinted surfaces, for panels and chips that should read as part of the product rather
than as neutral chrome. "Tiny" is the fainter of the two, for large areas; "low" carries
enough contrast for a selected or highlighted control.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorbackgroundbrandlowcontrast" id="$colorbackgroundbrandlowcontrast"></a>
<a name="colorBackgroundBrandLowContrast" id="colorBackgroundBrandLowContrast"></a>
### `$colorBackgroundBrandLowContrast`

Since Matomo Matomo

Brand-tinted background with a higher contrast than $colorBackgroundBrandTinyContrast.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorborderlight" id="$colorborderlight"></a>
<a name="colorBorderLight" id="colorBorderLight"></a>
### `$colorBorderLight`

Border color used for some separators and input outlines.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorborderbrand" id="$colorborderbrand"></a>
<a name="colorBorderBrand" id="colorBorderBrand"></a>
### `$colorBorderBrand`

Since Matomo Matomo

Brand-tinted border, the counterpart to $colorBorder for elements drawn on a brand-tinted
surface.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorborder" id="$colorborder"></a>
<a name="colorBorder" id="colorBorder"></a>
### `$colorBorder`

Default border, for dividers and the outlines of cards, inputs and panels.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorborderalternative" id="$colorborderalternative"></a>
<a name="colorBorderAlternative" id="colorBorderAlternative"></a>
### `$colorBorderAlternative`

Not used by core stylesheets.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorboxshadow" id="$colorboxshadow"></a>
<a name="colorBoxShadow" id="colorBoxShadow"></a>
### `$colorBoxShadow`

Color of box shadows.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$shadowoverlay" id="$shadowoverlay"></a>
<a name="shadowOverlay" id="shadowOverlay"></a>
### `$shadowOverlay`

Box shadow of overlays such as dropdown panels, menus and cards.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorcode" id="$colorcode"></a>
<a name="colorCode" id="colorCode"></a>
### `$colorCode`

Text color of code blocks, also the hover background of the period selector options.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorcodebackground" id="$colorcodebackground"></a>
<a name="colorCodeBackground" id="colorCodeBackground"></a>
### `$colorCodeBackground`

Background color of code blocks.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorwidgetbackground" id="$colorwidgetbackground"></a>
<a name="colorWidgetBackground" id="colorWidgetBackground"></a>
### `$colorWidgetBackground`

Background color of elevated content surfaces.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$colorwidgetborder" id="$colorwidgetborder"></a>
<a name="colorWidgetBorder" id="colorWidgetBorder"></a>
### `$colorWidgetBorder`

Not used by core stylesheets.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`

<a name="$filteronillustration" id="$filteronillustration"></a>
<a name="filterOnIllustration" id="filterOnIllustration"></a>
### `$filterOnIllustration`

CSS filter applied to illustrations, to adapt them to the theme mode.

#### Signature

- It can be one of the following types:
    - `string`
    - `Piwik\Plugin\array&lt;string&gt;`
