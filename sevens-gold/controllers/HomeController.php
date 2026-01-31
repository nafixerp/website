<?php
/**
 * Home Controller
 */

class HomeController extends Controller {
    
    public function index() {
        $productModel = new Product();
        $bannerModel = new Banner();
        $categoryModel = new Category();
        
        $data = [
            'pageTitle' => 'Sevens Gold - Premium Jewelry Store in Ernakulam',
            'seo' => $this->getSeoMeta('home'),
            'banners' => $bannerModel->getActive('hero'),
            'featuredProducts' => $productModel->getFeatured(8),
            'newArrivals' => $productModel->getNewArrivals(8),
            'bridalProducts' => $productModel->getBridal(4),
            'categories' => $categoryModel->getWithProductCount()
        ];
        
        $this->render('pages/home', $data);
    }
}
