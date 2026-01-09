<?php
class Helloqb extends CI_Controller
{
    public function __construct()
    {
      parent::__construct();
      $this->load->model("Helloqb_Model");
      if( ! $this->session->userdata('id') )
      return redirect('login');
      
    }
    function logoutdata()
    {
        $this->session->unset_userdata('id');
        return redirect("login");
    }
    
    function dispdata()
    {
        // error_reporting();
        $id=$this->session->userdata('id');
        $result['data1']=$this->Helloqb_Model->username($id);
        // echo $id;
        $result['data']=$this->Helloqb_Model->disprecord();
        // print_r($result);
        $this->load->view("display",$result);
        // base_url();
        // site_url();
    }
    function editdata($id)
    {
        // $id=$this->input->get("ep");
        $result1['data']=$this->Helloqb_Model->editrecord($id);
        // print_r($result);
        $this->load->view("edit",$result1);
        if($this->input->post('submit'))
        {
            $name=$this->input->post("name");
            $address=$this->input->post("address");
            $email=$this->input->post("email");
            $password=$this->input->post("password");
            $filename=$_FILES['upoloadfile']['name'];
            $tempname=$_FILES['upoloadfile']['tmp_name'];
            $folder='image/'.$filename;
            move_uploaded_file($tempname,$folder);
            
            if($folder=='image/')
            {
           $result2['data']=$this->Helloqb_Model->oldimage($id);
           $oldimage=$result2['data'][0]->image;
           $data=array("name"=>$name,"address"=>$address,"email"=>$email,"password"=>$password,"image"=>$oldimage);
           if($this->Helloqb_Model->updaterecordoldimg($data,$id))
            {
                redirect("Helloqb/dispdata");
            }
            else{
                echo "update unsuccessful";
            }
        }
        else
        {
            $data=array("name"=>$name,"address"=>$address,"email"=>$email,"password"=>$password,"image"=>$folder);
            if($this->Helloqb_Model->updaterecord($data,$id))
            {
                redirect("Helloqb/dispdata");
            }
            else{
                echo "update unsuccessful";
            }
        }
        }
    }
    function deletedata($id)
    {
        // echo "<pre>";
        // print_r($_GET['del']);
        // die;
        // $id=$this->input->get("del");

        $this->Helloqb_Model->deleterecord($id);
        return redirect("Helloqb/dispdata");

    }
    function addArticle()
    {
        $this->load->view("addaritcle.php");
        if($this->input->post('submit'))
        {
            $title=$this->input->post("title");
            $description=$this->input->post("description");
            $category=$this->input->post("category");
            $data=array("title"=>$title,"description"=>$description,"category"=>$category);
            $this->Helloqb_Model->savearticle($data);
            
            
        }
    }
    
    
}


?>