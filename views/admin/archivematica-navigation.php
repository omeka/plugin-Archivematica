<nav id="section-nav" class="navigation vertical" aria-label="<?php echo __('Archivematica'); ?>">
<?php
    // A URI page counts as current on any URL it prefixes, so SIP Exports would match import pages too
    $controller = Zend_Controller_Front::getInstance()->getRequest()->getControllerName();
    $navArray = [
        [
            'label' => __('SIP Exports'),
            'module' => 'archivematica',
            'controller' => 'index',
            'route' => 'default',
            'active' => $controller === 'index',
            'resource' => 'Archivematica_Index',
        ],
        [
            'label' => __('DIP Imports'),
            'module' => 'archivematica',
            'controller' => 'import',
            'route' => 'default',
            'active' => $controller === 'import',
            'resource' => 'Archivematica_Import',
        ],
    ];
    echo nav($navArray, 'admin_navigation_archivematica');
?>
</nav>
