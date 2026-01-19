<?php
class DbUsers{
    public $id;
    public $name;
    public $email;
    public $address;
    public $phone;
    public $role_id;
    public $status;
  

    public function __construct($id, $name,$email,$address,$phone,$role_id,$status){
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->address = $address;        
        $this->phone = $phone;
        $this->role_id = $role_id;  
        $this->status = $status;
      
      }
    public static function allItems(){
        global $db;
        $result = $db->query("SELECT u.id,u.name,u.email,u.role_id,r.name as rolename FROM db_users u ,db_roles r where u.role_id = r.id");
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
    public static function readById($id) {
        global $db;
        $id = (int)$id;
        $sql = "SELECT * FROM db_users WHERE id = $id";
        $res = $db->query($sql);
        if ($res) {
          return $res->fetch_assoc();
        } else {
          return "Query failed: " . $db->error;
        }
    }
    
    public static function delete($id) {
        global $db;
        $sql = "DELETE FROM db_users WHERE id = $id";
        if ($db->query($sql)) {
          if ($db->affected_rows > 0) {
            return "Delete successful.";
          } else {
            return "No record found with ID $id.";
          }
        } else {
          return "Delete failed: " . $db->error;
        }
    }
}
?>
