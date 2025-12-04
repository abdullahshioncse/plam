<?php
namespace Opencart\Catalog\Controller\Extension\OcThemePlum\Startup;
class ThemePlum extends \Opencart\System\Engine\Controller {
	public function index(): void {
		if ($this->config->get('config_theme') == 'theme_plum' && $this->config->get('theme_theme_plum_status')) {
			// Add event via code instead of DB
			// Could also just set view/common/header/before
			$this->event->register('view/*/before', new \Opencart\System\Engine\Action('extension/oc_theme_plum/startup/theme_plum.event'));
		}
	}

	public function event(string &$route, array &$args, mixed &$output): void {
		$override = ['common/currency','common/header','common/search','common/home','common/cart','common/footer','product/product','product/category','account/login', 'account/returns_form'];


		if (in_array($route, $override)) {
			$route = 'extension/oc_theme_plum/' . $route;
		}
	}
}