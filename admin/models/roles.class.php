<?php 
class DbRoles{
    public $id;
    public $name;
    public $action;
    public function __construct($id,$name,$action){
        $this->id= $id;
        $this->name= $name;
        $this->action= $action;
    }
    public static function readAll(){
        global $db;
        $result = $db->query("select * from db_roles");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
     public function create(){
        global $db;
        $val = $db->query("insert into db_roles(name,action)values('$this->name','$this->action')");
        if($val){
            return "Added role successfully";
        }else{
            return $db->error;
        }
       
    }
}
?>