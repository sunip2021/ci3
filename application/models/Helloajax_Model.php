<?php
class Helloajax_Model extends CI_Model
{
    function getCountry(){
        $this->db->select("*");
        $this->db->from("country");
        $query=$this->db->get();
        return $query->result();
    }
    function getStatebycid($countryid)
    {
        $this->db->select("*");
        $this->db->from("state");
        $this->db->where("country_id",$countryid);
        $query=$this->db->get();
        return $query->result();
    }
    function getCitybysid($stateid)
    {
        $this->db->select("*");
        $this->db->from("city");
        $this->db->where("state_id",$stateid);
        $query=$this->db->get();
        return $query->result();
    }
    function getLan()
    {
        $this->db->select("*");
        $this->db->from("language");
        $query=$this->db->get();
        return $query->result();
    }
    function saverecord($data,$country,$state,$city,$lang)
    {

        if($this->db->insert('empinfo1',$data))
        {
            
            $lastid= $this->db->insert_id();
            $data1=array("emp_id"=>$lastid,"country"=>$country,"state"=>$state,"city"=>$city);
            $this->db->insert('emp_country',$data1);
            $language=explode(",", $lang);
            for ($i=0; $i <count($language) ; $i++) {
               $data2=array("emp_id"=>$lastid,"language"=>$language[$i]);
               $this->db->insert('emp_lan',$data2);
            }
            
            
            return true;
        }
        else
        {
            return false;
        }
        
    }
    function disprecord()
    {
        // $sql="SELECT * FROM `language` WHERE `lan_id` IN (SELECT `language_lan_id` FROM `user_lan` WHERE `registration_id`= 50 );";
        $this->db->select("*");
        $this->db->from("empinfo1");
        // $this->db->join("emp_country","emp_country.emp_id=empinfo1.emp_id");
        // $this->db->join("country","emp_country.country=country.country_id");
        // $this->db->join("state","emp_country.state=state.state_id");
        // $this->db->join("city","emp_country.city=city.city_id");
        $query=$this->db->get();
        return $query->result();
    }
    function countrystatecity($id)
    {
        $this->db->select("country.country_name,state.state_name,city.city_name");
        $this->db->from("emp_country");
        $this->db->join("country","emp_country.country=country.country_id");
        $this->db->join("state","emp_country.state=state.state_id");
        $this->db->join("city","emp_country.city=city.city_id");
        $this->db->where("emp_country.emp_id",$id);
        $query=$this->db->get();
        return $query->result();
    }
    function findlang($id)
    {
        // SELECT * FROM `language` WHERE `lan_id` IN (SELECT `language_lan_id` FROM `user_lan` WHERE `registration_id`= 50 );
        $this->db->select('language');
        $this->db->from("emp_lan");
        $this->db->where("emp_id",$id);
        $sub_query = $this->db->get_compiled_select();
        $this->db->select('lan_name');
        $this->db->from('language');
        $this->db->where("lan_id IN ($sub_query)");
        $query=$this->db->get();
        return $query->result();
    }
    function editrecord($id)
    {
        $this->db->select("*");
        $this->db->from("empinfo1");
        $this->db->join("emp_country","empinfo1.emp_id=emp_country.emp_id");
        // $this->db->join("emp_lan","empinfo1.emp_id=emp_lan.emp_id");
        $this->db->where("empinfo1.emp_id",$id);
        $query=$this->db->get();
        return $query->result();
    }
    function editlan($id)
    {
    //    $sql="SELECT lan_name FROM language WHERE lan_id IN (SELECT language FROM emp_lan WHERE emp_id= (SELECT emp_id FROM empinfo1 WHERE emp_id=5))";
    // $sql="SELECT lan_name FROM language WHERE lan_id IN (SELECT language FROM emp_lan WHERE emp_id= 5)";
    //    $this->db->select("language");
    //    $this->db->from("emp_lan");
    //    $this->db->where("emp_id",$id);
    //    $sub_query = $this->db->get_compiled_select();
    //    $this->db->select("lan_name");
    //    $this->db->from("language");
    //    $this->db->where("lan_id IN ($sub_query)");
    //    $query=$this->db->get();
    //     return $query->result();
        $this->db->select("language");
       $this->db->from("emp_lan");
       $this->db->where("emp_id",$id);
       $query=$this->db->get();
       return $query->result();
    }
    function delrecord1($empid)
    {
        $this->db->where('emp_id',$empid);
        $this->db->delete('empinfo1');
    }
    function delrecord2($empid)
    {
        $this->db->where('emp_id',$empid);
        $this->db->delete('emp_country');
    }
    function delrecord3($empid)
    {
        $this->db->where('emp_id',$empid);
        $this->db->delete('emp_lan');
    }
    function oldimage($empid)
    {
        $this->db->select("image");
        $this->db->from("empinfo1");
        $this->db->where("emp_id",$empid);
        $query=$this->db->get();
        return $query->result();
    }
    function saverecord1($data,$country,$state,$city,$lang)
    {
        if($this->db->insert('empinfo1',$data))
        {
            
            $lastid= $this->db->insert_id();
            $data1=array("emp_id"=>$lastid,"country"=>$country,"state"=>$state,"city"=>$city);
            $this->db->insert('emp_country',$data1);
            $language=explode(",", $lang);
            for ($i=0; $i <count($language) ; $i++) {
               $data2=array("emp_id"=>$lastid,"language"=>$language[$i]);
               $this->db->insert('emp_lan',$data2);
            }
            
            
            return true;
        }
        else
        {
            return false;
        }
    }
}

?>