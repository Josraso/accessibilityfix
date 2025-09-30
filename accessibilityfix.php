<?php
/**
 * Módulo de Accesibilidad para PrestaShop
 * Cumplimiento Red.es - WCAG 2.1 AA
 * 
 * @author Tu Nombre
 * @version 1.0.0
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class AccessibilityFix extends Module
{
    public function __construct()
    {
        $this->name = 'accessibilityfix';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Tu Nombre';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Accesibilidad Red.es');
        $this->description = $this->l('Mejoras de accesibilidad para cumplir con Red.es y WCAG 2.1 AA');
        $this->ps_versions_compliancy = array('min' => '1.7', 'max' => _PS_VERSION_);
    }

    public function install()
    {
        return parent::install() &&
            $this->registerHook('displayHeader') &&
            $this->registerHook('displayTop') &&
            $this->registerHook('actionFrontControllerSetMedia') &&
            Configuration::updateValue('ACCESSIBILITY_ENABLED', 1) &&
            Configuration::updateValue('ACCESSIBILITY_CONTRAST_MODE', 0) &&
            Configuration::updateValue('ACCESSIBILITY_SHOW_GRAYSCALE', 1) &&
            Configuration::updateValue('ACCESSIBILITY_SHOW_HIGH_CONTRAST', 1) &&
            Configuration::updateValue('ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST', 1) &&
            Configuration::updateValue('ACCESSIBILITY_SHOW_LIGHT_BACKGROUND', 1) &&
            Configuration::updateValue('ACCESSIBILITY_SHOW_UNDERLINE_LINKS', 1) &&
            Configuration::updateValue('ACCESSIBILITY_SHOW_READABLE_FONT', 1) &&
            Configuration::updateValue('ACCESSIBILITY_SHOW_FONT_SIZE', 1) &&
            Configuration::updateValue('ACCESSIBILITY_BUTTON_POSITION', 'center-right');
    }

    public function uninstall()
    {
        return parent::uninstall() &&
            Configuration::deleteByName('ACCESSIBILITY_ENABLED') &&
            Configuration::deleteByName('ACCESSIBILITY_CONTRAST_MODE') &&
            Configuration::deleteByName('ACCESSIBILITY_SHOW_GRAYSCALE') &&
            Configuration::deleteByName('ACCESSIBILITY_SHOW_HIGH_CONTRAST') &&
            Configuration::deleteByName('ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST') &&
            Configuration::deleteByName('ACCESSIBILITY_SHOW_LIGHT_BACKGROUND') &&
            Configuration::deleteByName('ACCESSIBILITY_SHOW_UNDERLINE_LINKS') &&
            Configuration::deleteByName('ACCESSIBILITY_SHOW_READABLE_FONT') &&
            Configuration::deleteByName('ACCESSIBILITY_SHOW_FONT_SIZE') &&
            Configuration::deleteByName('ACCESSIBILITY_BUTTON_POSITION');
    }

    public function hookDisplayHeader()
    {
        $this->context->smarty->assign(array(
            'show_font_size' => Configuration::get('ACCESSIBILITY_SHOW_FONT_SIZE'),
            'show_grayscale' => Configuration::get('ACCESSIBILITY_SHOW_GRAYSCALE'),
            'show_high_contrast' => Configuration::get('ACCESSIBILITY_SHOW_HIGH_CONTRAST'),
            'show_negative_contrast' => Configuration::get('ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST'),
            'show_light_background' => Configuration::get('ACCESSIBILITY_SHOW_LIGHT_BACKGROUND'),
            'show_underline_links' => Configuration::get('ACCESSIBILITY_SHOW_UNDERLINE_LINKS'),
            'show_readable_font' => Configuration::get('ACCESSIBILITY_SHOW_READABLE_FONT'),
            'button_position' => Configuration::get('ACCESSIBILITY_BUTTON_POSITION'),
        ));
        
        return $this->display(__FILE__, 'displayHeader.tpl') . 
               $this->display(__FILE__, 'widgetConfig.tpl');
    }

    public function hookActionFrontControllerSetMedia()
    {
        $this->context->controller->registerStylesheet(
            'module-accessibility-css',
            'modules/' . $this->name . '/views/css/accessibility.css',
            array('media' => 'all', 'priority' => 200)
        );
        
        $this->context->controller->registerStylesheet(
            'module-accessibility-widget-css',
            'modules/' . $this->name . '/views/css/accessibility-widget.css',
            array('media' => 'all', 'priority' => 201)
        );
        
        $this->context->controller->registerJavascript(
            'module-accessibility-js',
            'modules/' . $this->name . '/views/js/accessibility.js',
            array('position' => 'bottom', 'priority' => 200)
        );
        
        $this->context->controller->registerJavascript(
            'module-accessibility-widget-js',
            'modules/' . $this->name . '/views/js/accessibility-widget.js',
            array('position' => 'bottom', 'priority' => 201)
        );
    }

    public function hookDisplayTop()
    {
        return '<a href="#main" class="skip-link">' . 
               $this->l('Saltar al contenido principal') . 
               '</a>';
    }

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submitAccessibilityConfig')) {
            Configuration::updateValue('ACCESSIBILITY_CONTRAST_MODE', 
                (int)Tools::getValue('ACCESSIBILITY_CONTRAST_MODE'));
            Configuration::updateValue('ACCESSIBILITY_SHOW_GRAYSCALE', 
                (int)Tools::getValue('ACCESSIBILITY_SHOW_GRAYSCALE'));
            Configuration::updateValue('ACCESSIBILITY_SHOW_HIGH_CONTRAST', 
                (int)Tools::getValue('ACCESSIBILITY_SHOW_HIGH_CONTRAST'));
            Configuration::updateValue('ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST', 
                (int)Tools::getValue('ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST'));
            Configuration::updateValue('ACCESSIBILITY_SHOW_LIGHT_BACKGROUND', 
                (int)Tools::getValue('ACCESSIBILITY_SHOW_LIGHT_BACKGROUND'));
            Configuration::updateValue('ACCESSIBILITY_SHOW_UNDERLINE_LINKS', 
                (int)Tools::getValue('ACCESSIBILITY_SHOW_UNDERLINE_LINKS'));
            Configuration::updateValue('ACCESSIBILITY_SHOW_READABLE_FONT', 
                (int)Tools::getValue('ACCESSIBILITY_SHOW_READABLE_FONT'));
            Configuration::updateValue('ACCESSIBILITY_SHOW_FONT_SIZE', 
                (int)Tools::getValue('ACCESSIBILITY_SHOW_FONT_SIZE'));
            Configuration::updateValue('ACCESSIBILITY_BUTTON_POSITION', 
                Tools::getValue('ACCESSIBILITY_BUTTON_POSITION'));
            
            $output .= $this->displayConfirmation($this->l('Configuración actualizada'));
        }

        return $output . $this->renderForm();
    }

    protected function renderForm()
    {
        $fields_form = array(
            'form' => array(
                'legend' => array(
                    'title' => $this->l('Configuración de Accesibilidad'),
                    'icon' => 'icon-cogs'
                ),
                'input' => array(
                    array(
                        'type' => 'select',
                        'label' => $this->l('Posición del botón'),
                        'name' => 'ACCESSIBILITY_BUTTON_POSITION',
                        'desc' => $this->l('Elige dónde mostrar el botón de accesibilidad'),
                        'options' => array(
                            'query' => array(
                                array('id' => 'top-right', 'name' => $this->l('Arriba Derecha')),
                                array('id' => 'top-left', 'name' => $this->l('Arriba Izquierda')),
                                array('id' => 'center-right', 'name' => $this->l('Centro Derecha')),
                                array('id' => 'center-left', 'name' => $this->l('Centro Izquierda')),
                                array('id' => 'bottom-right', 'name' => $this->l('Abajo Derecha')),
                                array('id' => 'bottom-left', 'name' => $this->l('Abajo Izquierda')),
                            ),
                            'id' => 'id',
                            'name' => 'name'
                        )
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Modo alto contraste (admin)'),
                        'name' => 'ACCESSIBILITY_CONTRAST_MODE',
                        'is_bool' => true,
                        'desc' => $this->l('Activar modo de alto contraste para todo el sitio por defecto'),
                        'values' => array(
                            array(
                                'id' => 'active_on',
                                'value' => 1,
                                'label' => $this->l('Sí')
                            ),
                            array(
                                'id' => 'active_off',
                                'value' => 0,
                                'label' => $this->l('No')
                            )
                        ),
                    ),
                    array(
                        'type' => 'html',
                        'name' => '',
                        'html_content' => '<hr><h4>' . $this->l('Opciones a mostrar en el widget') . '</h4>'
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Mostrar "Aumentar/Disminuir fuente"'),
                        'name' => 'ACCESSIBILITY_SHOW_FONT_SIZE',
                        'is_bool' => true,
                        'values' => array(
                            array('id' => 'fs_on', 'value' => 1, 'label' => $this->l('Sí')),
                            array('id' => 'fs_off', 'value' => 0, 'label' => $this->l('No'))
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Mostrar "Escala de grises"'),
                        'name' => 'ACCESSIBILITY_SHOW_GRAYSCALE',
                        'is_bool' => true,
                        'values' => array(
                            array('id' => 'gs_on', 'value' => 1, 'label' => $this->l('Sí')),
                            array('id' => 'gs_off', 'value' => 0, 'label' => $this->l('No'))
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Mostrar "Alto contraste"'),
                        'name' => 'ACCESSIBILITY_SHOW_HIGH_CONTRAST',
                        'is_bool' => true,
                        'values' => array(
                            array('id' => 'hc_on', 'value' => 1, 'label' => $this->l('Sí')),
                            array('id' => 'hc_off', 'value' => 0, 'label' => $this->l('No'))
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Mostrar "Contraste negativo"'),
                        'name' => 'ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST',
                        'is_bool' => true,
                        'values' => array(
                            array('id' => 'nc_on', 'value' => 1, 'label' => $this->l('Sí')),
                            array('id' => 'nc_off', 'value' => 0, 'label' => $this->l('No'))
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Mostrar "Fondo claro"'),
                        'name' => 'ACCESSIBILITY_SHOW_LIGHT_BACKGROUND',
                        'is_bool' => true,
                        'values' => array(
                            array('id' => 'lb_on', 'value' => 1, 'label' => $this->l('Sí')),
                            array('id' => 'lb_off', 'value' => 0, 'label' => $this->l('No'))
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Mostrar "Subrayar enlaces"'),
                        'name' => 'ACCESSIBILITY_SHOW_UNDERLINE_LINKS',
                        'is_bool' => true,
                        'values' => array(
                            array('id' => 'ul_on', 'value' => 1, 'label' => $this->l('Sí')),
                            array('id' => 'ul_off', 'value' => 0, 'label' => $this->l('No'))
                        ),
                    ),
                    array(
                        'type' => 'switch',
                        'label' => $this->l('Mostrar "Fuente legible"'),
                        'name' => 'ACCESSIBILITY_SHOW_READABLE_FONT',
                        'is_bool' => true,
                        'values' => array(
                            array('id' => 'rf_on', 'value' => 1, 'label' => $this->l('Sí')),
                            array('id' => 'rf_off', 'value' => 0, 'label' => $this->l('No'))
                        ),
                    ),
                ),
                'submit' => array(
                    'title' => $this->l('Guardar'),
                )
            ),
        );

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->submit_action = 'submitAccessibilityConfig';
        
        $helper->fields_value['ACCESSIBILITY_BUTTON_POSITION'] = 
            Configuration::get('ACCESSIBILITY_BUTTON_POSITION');
        $helper->fields_value['ACCESSIBILITY_CONTRAST_MODE'] = 
            Configuration::get('ACCESSIBILITY_CONTRAST_MODE');
        $helper->fields_value['ACCESSIBILITY_SHOW_GRAYSCALE'] = 
            Configuration::get('ACCESSIBILITY_SHOW_GRAYSCALE');
        $helper->fields_value['ACCESSIBILITY_SHOW_HIGH_CONTRAST'] = 
            Configuration::get('ACCESSIBILITY_SHOW_HIGH_CONTRAST');
        $helper->fields_value['ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST'] = 
            Configuration::get('ACCESSIBILITY_SHOW_NEGATIVE_CONTRAST');
        $helper->fields_value['ACCESSIBILITY_SHOW_LIGHT_BACKGROUND'] = 
            Configuration::get('ACCESSIBILITY_SHOW_LIGHT_BACKGROUND');
        $helper->fields_value['ACCESSIBILITY_SHOW_UNDERLINE_LINKS'] = 
            Configuration::get('ACCESSIBILITY_SHOW_UNDERLINE_LINKS');
        $helper->fields_value['ACCESSIBILITY_SHOW_READABLE_FONT'] = 
            Configuration::get('ACCESSIBILITY_SHOW_READABLE_FONT');
        $helper->fields_value['ACCESSIBILITY_SHOW_FONT_SIZE'] = 
            Configuration::get('ACCESSIBILITY_SHOW_FONT_SIZE');

        return $helper->generateForm(array($fields_form));
    }
}