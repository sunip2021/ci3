<?php 
class Helloqb_Model extends CI_Model
{
    function saverecord($data)
    {
        
        $this->db->insert('empinfo',$data);
        
    }
    function disprecord()
    {
        $id=$this->session->userdata('id');
        $this->db->select("*");
        $this->db->from("empinfo");
        $this->db->where("id",$id);
        $query=$this->db->get();
        return $query->result();
    }
    function editrecord($id)
    {
        $this->db->select("*");
        $this->db->from("empinfo");
        $this->db->where("id",$id);
        $query=$this->db->get();
        return $query->result();
    }
    function updaterecord($data,$id)
    {
        $this->db->where('id',$id);
        $query=$this->db->update('empinfo',$data);
        if($query)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    function oldimage($id)
    {
        $this->db->select("image");
        $this->db->from("empinfo");
        $this->db->where("id",$id);
        $query=$this->db->get();
        return $query->result();
    }
    function updaterecordoldimg($data,$id)
    {
        $this->db->where('id',$id);
        $query=$this->db->update('empinfo',$data);
        if($query)
        {
            return true;
        }
        else
        {
            return false;
        }
    }
    function deleterecord($id)
    {
         $this->db->where('id',$id);
         $this->db->delete('empinfo');
         
    }
    function login($email,$pass)
    {
        $this->db->select("*");
		$this->db->from("empinfo");
		$this->db->where("email",$email);
		$this->db->where("password",$pass);
		$query=$this->db->get();
		if($query->num_rows())
		{
			return $query->result();
		}
		else
		{
			return false;
		}
    }
    function username($id)
    {
        $this->db->select("*");
        $this->db->from("empinfo");
        $this->db->where("id",$id);
        $query=$this->db->get();
        return $query->result();
    }
    function savearticle($data)
    {
      $this->db->insert('article',$data);
        

    }
}
?>