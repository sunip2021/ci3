<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
// header('Access-Control-Allow-Origin: *');
class Helloajax extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Helloajax_Model");
    }
    public function index()
	{
        $result['data']=$this->Helloajax_Model->getCountry();
        $result['data1']=$this->Helloajax_Model->getLan();
        $this->load->view("forminsertajax",$result);
	}
    function getState(){ 
       
        $countryid=$_POST['country'];
        $result1['data']=$this->Helloajax_Model->getStatebycid($countryid);
        echo json_encode($result1);
    }
    function getCity()
    {
        $stateid=$_POST['state'];
        $result2['data']=$this->Helloajax_Model->getCitybysid($stateid);
        echo json_encode($result2);
    }
    function savedata()
    {
        
        // $this->load->view("forminsertajax");
            $name=$this->input->post("name") ;
            $address=$this->input->post("address") ;
            $email=$this->input->post("email") ;
            $password=$this->input->post("password") ;
            $dob=$this->input->post("dob") ;
            $country=$this->input->post("country") ;
            $state=$this->input->post("state") ;
            $city=$this->input->post("city") ;
            $gender=$this->input->post("gender") ;
            $lang=$this->input->post("language");
            // $language=$this->input->post("language") ;
            $filename=$_FILES['uploadfile']['name'];
            $tempname=$_FILES['uploadfile']['tmp_name'];
            $folder='image/'.$filename;
            move_uploaded_file($tempname,$folder);
            $data=array("name"=>$name,"address"=>$address,"email"=>$email,"password"=>$password,"dob"=>$dob,"gender"=>$gender,"image"=>$folder);
            
            // echo json_encode("successfully inserted");
            $this->Helloajax_Model->saverecord($data,$country,$state,$city,$lang);
           
            
            // echo json_encode($data);
            //return $data;
            // $this->Helloqb_Model->saverecord($data);
            // echo $name,$address,$email,$password;
            // return redirect("Helloqb/dispdata");
       
    }
    public function view()
	{
		$this->load->view('displayajax');

	}
    function dispdata()
    {
        $result['data']=$this->Helloajax_Model->disprecord();
        // $oldimage=$result2['data'][0]->image;
        for($i=0;$i<count($result['data']);$i++)
        {
            $id=$result['data'][$i]->emp_id;
            $result['data1'][]=$this->Helloajax_Model->countrystatecity($id);
        }
        for($i=0;$i<count($result['data']);$i++)
        {
            $id=$result['data'][$i]->emp_id;
            $result['data2'][]=$this->Helloajax_Model->findlang($id);
            // $langName="";
            // foreach($result['data2'] as $lang)
            // {
            //     $langName .= $lang.',';
            // }
            // $result['data3'][]=$langName;
            // $lang_name=$result['data2']->language;
        }
            echo json_encode($result);
    }
    function editdata()
    {
        $id=$this->input->get("ep");
        // echo $id;
        $result['data']=$this->Helloajax_Model->editrecord($id);
        $result['data1']=$this->Helloajax_Model->getCountry();
        $result['data2']=$this->Helloajax_Model->getLan();
        $result['data3']=$this->Helloajax_Model->editlan($id);
        // echo "<pre>";
        // print_r($result);
        $this->load->view("editajax", $result);
    }
    function updatedata(){
            $empid=$this->input->post("empid") ;
            $name=$this->input->post("name") ;
            $address=$this->input->post("address") ;
            $email=$this->input->post("email") ;
            $password=$this->input->post("password") ;
            $dob=$this->input->post("dob") ;
            $country=$this->input->post("country") ;
            $state=$this->input->post("state") ;
            $city=$this->input->post("city") ;
            $gender=$this->input->post("gender") ;
            $lang=$this->input->post("language");
            $result2['data']=$this->Helloajax_Model->oldimage($_POST['empid']);
            $oldimage=$result2['data'][0]->image;
            $data=array("emp_id"=> $empid,"name"=>$name,"address"=>$address,"email"=>$email,"password"=>$password,"dob"=>$dob,"gender"=>$gender,"image"=>$oldimage);
            if($_POST['uploadfile'] == 'undefined'){
            $this->Helloajax_Model->delrecord3($empid);
            $this->Helloajax_Model->delrecord2($empid);
            $this->Helloajax_Model->delrecord1($empid);
            $this->Helloajax_Model->saverecord1($data,$country,$state,$city,$lang);
            // return redirect("Helloajax/view");
            }
            else{
                $filename=$_FILES['uploadfile']['name'];
                $tempname=$_FILES['uploadfile']['tmp_name'];
                $folder='image/'.$filename;
                move_uploaded_file($tempname,$folder);
                $data=array("name"=>$name,"address"=>$address,"email"=>$email,"password"=>$password,"dob"=>$dob,"gender"=>$gender,"image"=>$folder);
                $this->Helloajax_Model->delrecord3($empid);
                $this->Helloajax_Model->delrecord2($empid);
                $this->Helloajax_Model->delrecord1($empid);
                $this->Helloajax_Model->saverecord($data,$country,$state,$city,$lang);
                // return redirect("Helloajax/view");
                
            }
    }
    function deletedata()
    {
                $empid=$this->input->get("ep");        
                $this->Helloajax_Model->delrecord3($empid);
                $this->Helloajax_Model->delrecord2($empid);
                $this->Helloajax_Model->delrecord1($empid);
                return redirect("Helloajax/view");
    }
}



?>