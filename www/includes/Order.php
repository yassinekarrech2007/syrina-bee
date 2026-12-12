<?php
/**
 * Order Model
 * Syrina Bee
 */

require_once dirname(__DIR__) . '/config/config.php';

class Order {
    private $collection;
    
    public function __construct() {
        $this->collection = getCollection(COLLECTION_ORDERS);
    }
    
    /**
     * Get all orders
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
     * Get orders by status
     */
    public function getByStatus($status) {
        return $this->getAll(['status' => $status]);
    }
    
    /**
     * Get recent orders
     */
    public function getRecent($limit = 10) {
        return $this->getAll([], ['limit' => $limit]);
    }
    
    /**
     * Get single order by ID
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
     * Get order by order number
     */
    public function getByOrderNumber($orderNumber) {
        return $this->collection->findOne(['order_number' => $orderNumber]);
    }
    
    /**
     * Create new order
     */
    public function create($customerData, $items, $totals) {
        $order = [
            'order_number' => generateOrderNumber(),
            'customer' => [
                'name' => $customerData['name'],
                'email' => $customerData['email'],
                'phone' => $customerData['phone'],
                'address' => $customerData['address'],
                'city' => $customerData['city'],
                'notes' => $customerData['notes'] ?? ''
            ],
            'items' => $items,
            'subtotal' => (float) $totals['subtotal'],
            'shipping' => (float) $totals['shipping'],
            'total' => (float) $totals['total'],
            'payment_method' => 'cod', // Cash on Delivery
            'status' => 'pending',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $result = $this->collection->insertOne($order);
        
        if ($result->getInsertedId()) {
            return $order['order_number'];
        }
        
        return false;
    }
    
    /**
     * Update order status
     */
    public function updateStatus($id, $status) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            $result = $this->collection->updateOne(
                ['_id' => $objectId],
                [
                    '$set' => [
                        'status' => $status,
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            );
            
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Add note to order
     */
    public function addNote($id, $note) {
        try {
            $objectId = new MongoDB\BSON\ObjectId($id);
            
            $result = $this->collection->updateOne(
                ['_id' => $objectId],
                [
                    '$push' => [
                        'admin_notes' => [
                            'note' => $note,
                            'created_at' => new MongoDB\BSON\UTCDateTime()
                        ]
                    ],
                    '$set' => [
                        'updated_at' => new MongoDB\BSON\UTCDateTime()
                    ]
                ]
            );
            
            return $result->getModifiedCount() > 0;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Delete order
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
     * Count orders
     */
    public function count($filter = []) {
        return $this->collection->countDocuments($filter);
    }
    
    /**
     * Count orders by status
     */
    public function countByStatus($status) {
        return $this->count(['status' => $status]);
    }
    
    /**
     * Get total revenue
     */
    public function getTotalRevenue($status = 'delivered') {
        $pipeline = [
            ['$match' => ['status' => $status]],
            ['$group' => ['_id' => null, 'total' => ['$sum' => '$total']]]
        ];
        
        $result = $this->collection->aggregate($pipeline)->toArray();
        return $result[0]['total'] ?? 0;
    }
    
    /**
     * Get orders stats
     */
    public function getStats() {
        return [
            'total' => $this->count(),
            'pending' => $this->countByStatus('pending'),
            'confirmed' => $this->countByStatus('confirmed'),
            'processing' => $this->countByStatus('processing'),
            'shipped' => $this->countByStatus('shipped'),
            'delivered' => $this->countByStatus('delivered'),
            'cancelled' => $this->countByStatus('cancelled'),
            'revenue' => $this->getTotalRevenue()
        ];
    }
}
