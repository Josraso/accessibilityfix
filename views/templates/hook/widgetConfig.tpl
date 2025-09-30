{**
 * Configuración del widget desde el admin
 *}
<script>
window.accessibilityConfig = {
    showFontSize: {if Configuration::get('ACCESSIBILITY_SHOW_FONT_SIZE')}true{else}false{/if},
    showGrayscale: {if Configuration::get('ACCESSIBILITY_SHOW_GRAYSCALE')}true{else}false{/if},
    showHighContrast: {if Configuration::get('ACCESSIBILITY_SHOW_HIGH_CONTRAST')}true{else}false{/if},
    showNegativeContrast: {if Configuration::get('ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST')}true{else}false{/if},
    showLightBackground: {if Configuration::get('ACCESSIBILITY_SHOW_LIGHT_BACKGROUND')}true{else}false{/if},
    showUnderlineLinks: {if Configuration::get('ACCESSIBILITY_SHOW_UNDERLINE_LINKS')}true{else}false{/if},
    showReadableFont: {if Configuration::get('ACCESSIBILITY_SHOW_READABLE_FONT')}true{else}false{/if},
    buttonPosition: '{Configuration::get('ACCESSIBILITY_BUTTON_POSITION')|escape:'javascript':'UTF-8'}'
};
console.log('Configuración de accesibilidad cargada:', window.accessibilityConfig);
</script>