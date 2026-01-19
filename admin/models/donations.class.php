<?php 
class DbDonations{
    public $id;
    public $donor_name;
    public $donor_email;
    public $amount;
    public $method;
    public $created_at;

    public function __construct($id, $donor_name, $donor_email, $amount, $method, $created_at) {
        $this->id = $id;
        $this->donor_name = $donor_name;
        $this->donor_email = $donor_email;
        $this->amount = $amount;
        $this->method = $method;
        $this->created_at = $created_at;
      
    }
      public static function allItems(){
        global $db;
        $result = $db->query("select d.id, d.donor_name, d.donor_email, d.amount,d.method, d.created_at from donations d");
        return $result->fetch_all(MYSQLI_ASSOC);

    }
     public function createDonation(){
        global $db;
        $val = $db->query("insert into donations(donor_name,donor_email,amount,method,created_at)values('$this->donor_name','$this->donor_email','$this->amount','$this->method','$this->created_at')");
        if($val){
            return "Thanks for your donation";
        }else{
            return $db->error;
        }
       
    }
     public static function delete($id) {
        global $db;
        $sql = "DELETE FROM donations WHERE id = $id";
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
