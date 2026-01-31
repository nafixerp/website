<?php
/**
 * Blog Controller
 */

class BlogController extends Controller {
    
    public function index() {
        $page = max(1, (int)$this->get('page', 1));
        $limit = 9;
        $offset = ($page - 1) * $limit;
        
        $posts = $this->db->fetchAll("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC LIMIT {$limit} OFFSET {$offset}");
        $totalPosts = $this->db->count('blog_posts', 'is_published = 1');
        
        $data = [
            'pageTitle' => 'Jewelry Guide & Blog - Sevens Gold',
            'posts' => $posts,
            'totalPosts' => $totalPosts,
            'currentPage' => $page,
            'totalPages' => ceil($totalPosts / $limit)
        ];
        
        $this->render('pages/blog', $data);
    }
    
    public function post($slug) {
        $post = $this->db->fetch("SELECT p.*, a.full_name as author_name FROM blog_posts p LEFT JOIN admin_users a ON p.author_id = a.id WHERE p.slug = :slug AND p.is_published = 1", ['slug' => $slug]);
        
        if (!$post) {
            $this->redirect('/blog');
            return;
        }
        
        // Increment view count
        $this->db->query("UPDATE blog_posts SET view_count = view_count + 1 WHERE id = :id", ['id' => $post['id']]);
        
        // Get related posts
        $relatedPosts = $this->db->fetchAll("SELECT * FROM blog_posts WHERE is_published = 1 AND id != :id ORDER BY published_at DESC LIMIT 3", ['id' => $post['id']]);
        
        $data = [
            'pageTitle' => $post['title'] . ' - Sevens Gold Blog',
            'post' => $post,
            'relatedPosts' => $relatedPosts
        ];
        
        $this->render('pages/blog-post', $data);
    }
}
