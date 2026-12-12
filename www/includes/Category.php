<?php
/**
 * Category Model
 * Syrina Bee
 */

require_once dirname(__DIR__) . '/config/config.php';

class Category {
    private $collection;
    
    public function __construct() {
        $this->collection = getCollection(COLLECTION_CATEGORIES);
    }
    
    /**
     * Get all categories
     */
    public function getAll($filter = [], $options = []) {
        $defaultOptions = [
            'sort' => ['name' => 1]
        ];
        $options = array_merge($defaultOptions, $options);
        
        $cursor = $this->collection->find($filter, $options);
        return $cursor->toArray();
    }
    
    /**
     * Get active categories
     */
    public function getActive() {
        return $this->getAll(['status' => 'active']);
    }
    
    /**
     * Get single category by ID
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
     * Get category by slug
     */
    public function getBySlug($slug) {
        return $this->collection->findOne(['slug' => $slug]);
    }
    
    /**
     * Create new category
     */
    public function create($data) {
        $category = [
            'name' => $data['name'],
            'slug' => $this->createSlug($data['name']),
            'description' => $data['description'] ?? '',
            'image' => $data['image'] ?? null,
            'status' => $data['status'] ?? 'active',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $this->collection->insertOne($category);
        return $result->getInsertedId();
    }
    
    /**
     * Update category
     */
    public function update($id, $data) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            $updateData = [
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $allowedFields = ['name', 'description', 'image', 'status'];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateData[$field] = $data[$field];
                }
            }
            
            if (isset($data['name'])) {
                $updateData['slug'] = $this->createSlug($data['name']);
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
     * Delete category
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
     * Count categories
     */
    public function count($filter = []) {
        return $this->collection->countDocuments($filter);
    }
    
    /**
     * Create URL-friendly slug
     */
    private function createSlug($text) {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);
        return $text;
    }
}
