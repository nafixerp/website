<?php
/**
 * API Controller - AJAX Endpoints
 */

class ApiController extends Controller {
    
    public function goldRate() {
        $goldRate = new GoldRate();
        $this->json([
            'success' => true,
            'data' => $goldRate->getCurrent()
        ]);
    }
    
    public function products() {
        $productModel = new Product();
        
        $filters = [
            'category_id' => $this->get('category'),
            'metal_type' => $this->get('metal'),
            'is_featured' => $this->get('featured'),
            'search' => $this->get('q'),
            'sort' => $this->get('sort')
        ];
        
        $limit = min(50, (int)$this->get('limit', 12));
        $offset = (int)$this->get('offset', 0);
        
        $products = $productModel->getAll($filters, $limit, $offset);
        
        $this->json([
            'success' => true,
            'data' => $products,
            'count' => count($products)
        ]);
    }
    
    public function submitEnquiry() {
        try {
            $enquiryModel = new Enquiry();
            
            $data = [
                'type' => $this->post('type', 'general'),
                'product_id' => $this->post('product_id') ?: null,
                'name' => $this->post('name'),
                'email' => $this->post('email'),
                'phone' => $this->post('phone'),
                'message' => $this->post('message'),
                'preferred_date' => $this->post('preferred_date') ?: null,
                'preferred_time' => $this->post('preferred_time'),
                'budget_range' => $this->post('budget_range')
            ];
            
            // Validate required fields
            if (empty($data['name']) || empty($data['email']) || empty($data['phone'])) {
                $this->json(['success' => false, 'error' => 'Please fill all required fields'], 400);
                return;
            }
            
            $enquiryModel->create($data);
            
            $this->json(['success' => true, 'message' => 'Enquiry submitted successfully']);
        } catch (Exception $e) {
            $this->json(['success' => false, 'error' => 'Failed to submit enquiry'], 500);
        }
    }
    
    public function newsletter() {
        try {
            $email = $this->post('email');
            $name = $this->post('name', '');
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->json(['success' => false, 'error' => 'Invalid email address'], 400);
                return;
            }
            
            // Check if already subscribed
            $existing = $this->db->fetch("SELECT id FROM newsletter_subscribers WHERE email = :email", ['email' => $email]);
            
            if ($existing) {
                $this->json(['success' => true, 'message' => 'You are already subscribed']);
                return;
            }
            
            $this->db->insert('newsletter_subscribers', [
                'email' => $email,
                'name' => $name
            ]);
            
            $this->json(['success' => true, 'message' => 'Successfully subscribed to newsletter']);
        } catch (Exception $e) {
            $this->json(['success' => false, 'error' => 'Failed to subscribe'], 500);
        }
    }
}
