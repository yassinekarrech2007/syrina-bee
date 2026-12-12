<?php
/**
 * Product Model
 * Syrina Bee
 */

require_once dirname(__DIR__) . '/config/config.php';

class Product {
    private $collection;
    
    public function __construct() {
        $this->collection = getCollection(COLLECTION_PRODUCTS);
    }
    
    /**
     * Get all products
     */
    public function getAll($filter = [], $options = []) {
        $defaultOptions = [
            'sort' => ['created_at' => -1]
        ];
        $options = array_merge($defaultOptions, $options);
        
        $cursor = $this->collection->find($filter, $options);
        return $cursor->toArray();
    }
    
    /**
     * Get active products only
     */
    public function getActive($limit = null) {
        $options = ['sort' => ['created_at' => -1]];
        if ($limit) {
            $options['limit'] = $limit;
        }
        return $this->getAll(['status' => 'active'], $options);
    }
    
    /**
     * Get featured products
     */
    public function getFeatured($limit = 8) {
        return $this->getAll(
            ['status' => 'active', 'featured' => true],
            ['limit' => $limit, 'sort' => ['created_at' => -1]]
        );
    }
    
    /**
     * Get products by category
     */
    public function getByCategory($categoryId, $limit = null) {
        $filter = ['status' => 'active', 'category_id' => $categoryId];
        $options = ['sort' => ['created_at' => -1]];
        if ($limit) {
            $options['limit'] = $limit;
        }
        return $this->getAll($filter, $options);
    }
    
    /**
     * Get single product by ID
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
     * Search products
     */
    public function search($query) {
        $filter = [
            'status' => 'active',
            '$or' => [
                ['name' => ['$regex' => $query, '$options' => 'i']],
                ['description' => ['$regex' => $query, '$options' => 'i']]
            ]
        ];
        return $this->getAll($filter);
    }
    
    /**
     * Create new product
     */
    public function create($data) {
        $product = [
            'name' => $data['name'],
            'slug' => $this->createSlug($data['name']),
            'description' => $data['description'] ?? '',
            'short_description' => $data['short_description'] ?? '',
            'price' => (float) $data['price'],
            'sale_price' => isset($data['sale_price']) && $data['sale_price'] > 0 ? (float) $data['sale_price'] : null,
            'image' => $data['image'] ?? null,
            'gallery' => $data['gallery'] ?? [],
            'category_id' => $data['category_id'] ?? null,
            'stock' => (int) ($data['stock'] ?? 0),
            'weight' => $data['weight'] ?? null,
            'featured' => isset($data['featured']) ? (bool) $data['featured'] : false,
            // Auto-set to inactive if stock is 0
            'status' => ((int) ($data['stock'] ?? 0) <= 0) ? 'inactive' : ($data['status'] ?? 'active'),
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $this->collection->insertOne($product);
        return $result->getInsertedId();
    }
    
    /**
     * Update product
     */
    public function update($id, $data) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            $updateData = [
                'updated_at' => new MongoDB\BSON\UTCDateTime()
            ];
            
            $allowedFields = ['name', 'description', 'short_description', 'price', 'sale_price', 
                            'image', 'gallery', 'category_id', 'stock', 'weight', 'featured', 'status'];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    if ($field === 'price' || $field === 'sale_price') {
                        $updateData[$field] = (float) $data[$field];
                    } elseif ($field === 'stock') {
                        $updateData[$field] = (int) $data[$field];
                        // Auto-set to inactive if stock is 0
                        if ((int) $data[$field] <= 0) {
                            $updateData['status'] = 'inactive';
                        }
                    } elseif ($field === 'featured') {
                        $updateData[$field] = (bool) $data[$field];
                    } else {
                        $updateData[$field] = $data[$field];
                    }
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
     * Delete product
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
     * Update stock
     */
    public function updateStock($id, $quantity) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            // First decrement the stock
            $result = $this->collection->updateOne(
                ['_id' => $objectId],
                ['$inc' => ['stock' => -$quantity]]
            );
            
            // Check if stock is now 0 or less, and set to inactive
            $product = $this->collection->findOne(['_id' => $objectId]);
            if ($product && $product['stock'] <= 0) {
                $this->collection->updateOne(
                    ['_id' => $objectId],
                    ['$set' => ['status' => 'inactive', 'stock' => 0]]
                );
            }
            
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Count products
     */
    public function count($filter = []) {
        return $this->collection->countDocuments($filter);
    }
    
    /**
     * Create URL-friendly slug
     */
    private function createSlug($text) {
        // Replace non-alphanumeric chars with dashes
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        // Try transliteration, ignore failures
        $converted = @iconv('utf-8', 'us-ascii//TRANSLIT//IGNORE', $text);
        if ($converted !== false && trim($converted, '-') !== '') {
            $text = $converted;
        }
        // Remove anything that's not alphanumeric or dash
        $text = preg_replace('~[^-a-zA-Z0-9]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        // Fallback: if slug is empty, generate one from timestamp
        if (empty($text)) {
            $text = 'product-' . time() . '-' . mt_rand(100, 999);
        }

        // Ensure uniqueness
        $baseSlug = $text;
        $counter = 1;
        while ($this->collection->findOne(['slug' => $text])) {
            $text = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $text;
    }
}

