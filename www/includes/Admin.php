<?php
/**
 * Admin Model
 * Syrina Bee
 */

require_once dirname(__DIR__) . '/config/config.php';

class Admin {
    private $collection;
    
    public function __construct() {
        $this->collection = getCollection(COLLECTION_ADMINS);
    }
    
    /**
     * Get all admins
     */
    public function getAll() {
        $cursor = $this->collection->find([], ['sort' => ['created_at' => -1]]);
        return $cursor->toArray();
    }
    
    /**
     * Get admin by ID
     */
    public function getById($id) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            return $this->collection->findOne(['_id' => $objectId]);
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Get admin by email
     */
    public function getByEmail($email) {
        return $this->collection->findOne(['email' => strtolower($email)]);
    }
    
    /**
     * Create new admin
     */
    public function create($data) {
        $admin = [
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'] ?? 'admin',
            'status' => $data['status'] ?? 'active',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        // Check if email already exists
        if ($this->getByEmail($data['email'])) {
            return ['error' => 'Email already exists'];
        }
        
        $result = $this->collection->insertOne($admin);
        return $result->getInsertedId();
    }
    
    /**
     * Verify admin credentials
     */
    public function verify($email, $password) {
        $admin = $this->getByEmail($email);
        
        if (!$admin) {
            return false;
        }
        
        if ($admin['status'] !== 'active') {
            return false;
        }
        
        if (password_verify($password, $admin['password'])) {
            // Update last login
            $this->collection->updateOne(
                ['_id' => $admin['_id']],
                ['$set' => ['last_login' => new MongoDB\BSON\UTCDateTime()]]
            );
            return $admin;
        }
        
        return false;
    }
    
    /**
     * Update admin
     */
    public function update($id, $data) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            $updateData = [
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ];
            
            if (isset($data['name'])) {
                $updateData['name'] = $data['name'];
            }
            
            if (isset($data['email'])) {
                $updateData['email'] = strtolower($data['email']);
            }
            
            if (isset($data['password']) && !empty($data['password'])) {
                $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
            
            if (isset($data['role'])) {
                $updateData['role'] = $data['role'];
            }
            
            if (isset($data['status'])) {
                $updateData['status'] = $data['status'];
            }
            
            $result = $this->collection->updateOne(
                ['_id' => $objectId],
                ['$set' => $updateData]
            );
            
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Delete admin
     */
    public function delete($id) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            $result = $this->collection->deleteOne(['_id' => $objectId]);
            return $result->getDeletedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Count admins
     */
    public function count() {
        return $this->collection->countDocuments();
    }
    
    /**
     * Create default admin if none exists
     */
    public function createDefaultAdmin() {
        if ($this->count() === 0) {
            return $this->create([
                'name' => 'Administrator',
                'email' => 'admin@syrinabee.tn',
                'password' => 'admin123',
                'role' => 'super_admin'
            ]);
        }
        return false;
    }
}
