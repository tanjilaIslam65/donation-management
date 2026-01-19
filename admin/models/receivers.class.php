<?php 
class DbReceivers{
    public $id;
    public $name;
    public $email;
    public $phone;
    public $address;
    public $category_id;
    public $role_id;
    public $status;
    public $created_at;
     

    public function __construct($id, $name, $email, $phone, $address, $category_id, $role_id, $status,$created_at) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->category_id = $category_id;
        $this->role_id = $role_id;    
        $this->status = $status;
        $this->created_at = $created_at;
    }
      public static function allItems(){
        global $db;
        $result = $db->query("select * from db_receivers");
        return $result->fetch_all(MYSQLI_ASSOC);

    }
     public function create(){
        global $db;
        $val = $db->query("insert into db_users(name,email,address,phone,role_id,status,created_at)values('$this->name','$this->email','$this->address','$this->phone','$this->role_id','$this->status','$this->created_at')");
        if($val){
            return "Added user successfully";
        }else{
            return $db->error;
        }
       
    }
}

?>