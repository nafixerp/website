<?php
/**
 * Page Controller - Static Pages
 */

class PageController extends Controller {
    
    public function about() {
        $page = $this->db->fetch("SELECT * FROM pages WHERE slug = 'about-us'");
        $gallery = $this->db->fetchAll("SELECT * FROM gallery WHERE category IN ('showroom', 'artisans') AND is_active = 1 ORDER BY sort_order LIMIT 12");
        
        $data = [
            'pageTitle' => 'About Us - Sevens Gold',
            'page' => $page,
            'gallery' => $gallery
        ];
        
        $this->render('pages/about', $data);
    }
    
    public function contact() {
        $data = [
            'pageTitle' => 'Contact Us - Sevens Gold',
            'seo' => $this->getSeoMeta('contact'),
            'success' => isset($_GET['success']),
            'csrf_token' => $this->generateCSRF()
        ];
        
        $this->render('pages/contact', $data);
    }
    
    public function submitContact() {
        try {
            $this->validateCSRF();
            
            $data = [
                'name' => $this->post('name'),
                'email' => $this->post('email'),
                'phone' => $this->post('phone'),
                'subject' => $this->post('subject'),
                'message' => $this->post('message'),
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null
            ];
            
            $this->db->insert('contact_messages', $data);
            
            $this->redirect('/contact?success=1');
        } catch (Exception $e) {
            $this->redirect('/contact?error=1');
        }
    }
    
    public function offers() {
        $offers = $this->db->fetchAll("SELECT * FROM offers WHERE is_active = 1 AND start_date <= CURDATE() AND end_date >= CURDATE() ORDER BY end_date ASC");
        
        $data = [
            'pageTitle' => 'Offers & Promotions - Sevens Gold',
            'offers' => $offers
        ];
        
        $this->render('pages/offers', $data);
    }
    
    public function customDesign() {
        $gallery = $this->db->fetchAll("SELECT * FROM gallery WHERE category = 'custom_designs' AND is_active = 1 ORDER BY sort_order LIMIT 12");
        
        $data = [
            'pageTitle' => 'Custom Design - Sevens Gold',
            'gallery' => $gallery,
            'success' => isset($_GET['success']),
            'csrf_token' => $this->generateCSRF()
        ];
        
        $this->render('pages/custom-design', $data);
    }
    
    public function submitCustomDesign() {
        try {
            $this->validateCSRF();
            
            $data = [
                'name' => $this->post('name'),
                'email' => $this->post('email'),
                'phone' => $this->post('phone'),
                'jewelry_type' => $this->post('jewelry_type'),
                'metal_preference' => $this->post('metal_preference'),
                'budget_range' => $this->post('budget_range'),
                'description' => $this->post('description'),
                'occasion' => $this->post('occasion'),
                'deadline' => $this->post('deadline') ?: null
            ];
            
            // Handle file uploads if any
            if (!empty($_FILES['reference_images']['name'][0])) {
                $uploadedImages = [];
                foreach ($_FILES['reference_images']['tmp_name'] as $key => $tmpName) {
                    if ($_FILES['reference_images']['error'][$key] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $_FILES['reference_images']['name'][$key],
                            'tmp_name' => $tmpName,
                            'error' => $_FILES['reference_images']['error'][$key],
                            'size' => $_FILES['reference_images']['size'][$key]
                        ];
                        $result = $this->uploadFile($file, UPLOAD_PATH . '/custom-designs');
                        if ($result['success']) {
                            $uploadedImages[] = $result['filename'];
                        }
                    }
                }
                $data['reference_images'] = json_encode($uploadedImages);
            }
            
            $this->db->insert('custom_designs', $data);
            
            $this->redirect('/custom-design?success=1');
        } catch (Exception $e) {
            $this->redirect('/custom-design?error=1');
        }
    }
}
