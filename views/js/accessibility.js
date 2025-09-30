/**
 * Mejoras de accesibilidad para PrestaShop
 * Cumplimiento Red.es - WCAG 2.1 AA
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // 9.2.4.4 - PROPÓSITO DE LOS ENLACES
    // ========================================
    
    function improveLinksDescriptions() {
        const genericLinks = document.querySelectorAll('a');
        
        genericLinks.forEach(link => {
            const text = link.textContent.trim().toLowerCase();
            
            // Enlaces con texto genérico
            if (text === 'clic aquí' || text === 'haz clic aquí' || 
                text === 'aquí' || text === 'click here' || 
                text === 'más información' || text === 'ver más' ||
                text === 'leer más') {
                
                let context = '';
                let parent = link.closest('h1, h2, h3, h4, h5, h6, p, div[class*="product"], article');
                
                if (parent) {
                    const heading = parent.querySelector('h1, h2, h3, h4, h5, h6');
                    if (heading) {
                        context = heading.textContent.trim();
                    } else {
                        context = parent.textContent.trim().substring(0, 50);
                    }
                }
                
                if (context && !link.getAttribute('aria-label')) {
                    link.setAttribute('aria-label', text + ' sobre ' + context);
                }
            }
            
            // Enlaces de productos sin texto descriptivo
            if (link.querySelector('img') && !link.textContent.trim()) {
                const img = link.querySelector('img');
                const alt = img.getAttribute('alt') || img.getAttribute('title') || '';
                if (alt && !link.getAttribute('aria-label')) {
                    link.setAttribute('aria-label', 'Ver detalles de ' + alt);
                }
            }
        });
    }
    
    // ========================================
    // 9.1.3.1 - MENÚS CON ARIA
    // ========================================
    
    function improveMenusAccessibility() {
        const dropdowns = document.querySelectorAll('[class*="dropdown"], .menu-item-has-children, .submenu-container');
        
        dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('a, button');
            const submenu = dropdown.querySelector('[class*="submenu"], [class*="dropdown-menu"], ul');
            
            if (trigger && submenu) {
                if (!trigger.hasAttribute('aria-expanded')) {
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.setAttribute('aria-haspopup', 'true');
                }
                
                if (!submenu.hasAttribute('role')) {
                    submenu.setAttribute('role', 'menu');
                }
                
                if (!submenu.id) {
                    const uniqueId = 'submenu-' + Math.random().toString(36).substr(2, 9);
                    submenu.id = uniqueId;
                    trigger.setAttribute('aria-controls', uniqueId);
                }
                
                const items = submenu.querySelectorAll('li > a');
                items.forEach(item => {
                    if (!item.hasAttribute('role')) {
                        item.setAttribute('role', 'menuitem');
                    }
                });
                
                trigger.addEventListener('click', function(e) {
                    const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
                    trigger.setAttribute('aria-expanded', !isExpanded);
                });
                
                trigger.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
                        trigger.setAttribute('aria-expanded', !isExpanded);
                    }
                });
            }
        });
    }
    
    // ========================================
    // 9.1.3.1 - JERARQUÍA DE ENCABEZADOS
    // ========================================
    
    function fixHeadingsHierarchy() {
        const headings = document.querySelectorAll('h1, h2, h3, h4, h5, h6');
        let expectedLevel = 1;
        let hasH1 = false;
        
        headings.forEach(heading => {
            const currentLevel = parseInt(heading.tagName[1]);
            
            if (currentLevel === 1) {
                hasH1 = true;
            }
            
            if (currentLevel > expectedLevel + 1) {
                console.warn('Salto en jerarquía de encabezados detectado:', heading);
            }
            
            expectedLevel = currentLevel;
        });
        
        if (!hasH1) {
            console.warn('No se encontró un encabezado H1 en la página');
        }
    }
    
    // ========================================
    // 9.1.3.1 - LABELS PARA SELECTS
    // ========================================
    
    function improveSelectLabels() {
        const selects = document.querySelectorAll('select');
        
        selects.forEach(select => {
            const hasLabel = select.id && document.querySelector(`label[for="${select.id}"]`);
            
            if (!hasLabel && !select.getAttribute('aria-label')) {
                const parentLabel = select.closest('label');
                
                if (!parentLabel) {
                    const context = select.closest('[class*="form-group"], .form-field, div');
                    if (context) {
                        const labelText = context.querySelector('.label, .form-label, label');
                        if (labelText) {
                            if (!select.id) {
                                select.id = 'select-' + Math.random().toString(36).substr(2, 9);
                            }
                            labelText.setAttribute('for', select.id);
                        }
                    }
                }
            }
        });
    }
    
    // ========================================
    // NAVEGACIÓN POR TECLADO
    // ========================================
    
    function improveKeyboardNavigation() {
        const interactiveElements = document.querySelectorAll(
            'a, button, input, select, textarea, [onclick], [role="button"]'
        );
        
        interactiveElements.forEach(el => {
            if (el.onclick && !el.matches('a, button, input, select, textarea')) {
                el.setAttribute('tabindex', '0');
                el.setAttribute('role', 'button');
                
                el.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        el.click();
                    }
                });
            }
        });
    }
    
    // ========================================
    // EJECUCIÓN
    // ========================================
    
    improveLinksDescriptions();
    improveMenusAccessibility();
    fixHeadingsHierarchy();
    improveSelectLabels();
    improveKeyboardNavigation();
    
    // Re-ejecutar en cambios dinámicos (AJAX)
    const observer = new MutationObserver(function(mutations) {
        improveLinksDescriptions();
        improveSelectLabels();
        improveKeyboardNavigation();
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
    
    console.log('? Mejoras de accesibilidad aplicadas');
});