<?php
// C:\Users\dinhg\.gemini\antigravity-ide\scratch\zchillstudio2\backend\models\Comment.php

class Comment {
    public static function create($db, $user_id, $admin_id, $product_id, $parent_id, $comment_text) {
        $stmt = $db->prepare("INSERT INTO comments (user_id, admin_id, product_id, parent_id, comment_text) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $admin_id, $product_id, $parent_id, $comment_text])) {
            return ["status" => "success", "message" => "Bình luận thành công."];
        }
        return ["status" => "error", "message" => "Bình luận thất bại."];
    }

    public static function getByProduct($db, $product_id) {
        $stmt = $db->prepare("
            SELECT c.*, 
                   u.full_name as user_name, u.username as user_uname,
                   a.username as admin_name
            FROM comments c
            LEFT JOIN users u ON c.user_id = u.id
            LEFT JOIN admins a ON c.admin_id = a.id
            WHERE c.product_id = ?
            ORDER BY c.created_at ASC
        ");
        $stmt->execute([$product_id]);
        $allComments = $stmt->fetchAll();

        // Organize comments into parent/child hierarchy
        $comments = [];
        $replies = [];

        foreach ($allComments as $comment) {
            if ($comment['parent_id'] === null) {
                $comment['replies'] = [];
                $comments[$comment['id']] = $comment;
            } else {
                $replies[] = $comment;
            }
        }

        foreach ($replies as $reply) {
            $parentId = $reply['parent_id'];
            if (isset($comments[$parentId])) {
                $comments[$parentId]['replies'][] = $reply;
            }
        }

        return array_values($comments);
    }

    public static function getAll($db) {
        $stmt = $db->query("
            SELECT c.*, 
                   u.username as user_uname, u.full_name as user_name,
                   a.username as admin_name,
                   p.name as product_name, p.slug as product_slug
            FROM comments c
            LEFT JOIN users u ON c.user_id = u.id
            LEFT JOIN admins a ON c.admin_id = a.id
            JOIN products p ON c.product_id = p.id
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public static function delete($db, $id) {
        $stmt = $db->prepare("DELETE FROM comments WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
