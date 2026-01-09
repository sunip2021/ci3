<?php 
class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model("Helloqb_Model");
        // $this->load->library('session');
        if($this->session->userdata('id'))
        {
            return redirect("Helloqb/dispdata");
        }
        // else
        // {
        //     return redirect("login");
        // }


    }
    function index()
    {
        // if($this->session->userdata('id'))
        // {
        //     return redirect("Helloqb/dispdata");
        // }
        $this->load->view("login");
        if($this->input->post("submit"))
		{
			$email=$this->input->post("email");
			$pass=$this->input->post("password");
            // echo $email,$pass;
			if($this->Helloqb_Model->login($email,$pass))
			{
                $result['data']=$this->Helloqb_Model->login($email,$pass);
                $id=$result['data'][0]->id;
                $this->session->set_userdata('id', $id);
                return redirect("Helloqb/dispdata");
            }
			else
			{
                $this->session->set_flashdata('Login_failed','Invalid Username/Password');
               
				return redirect("login");
			}
		}
    }
    function register()
    {
        $this->load->view("forminsert");
        
    }
    function savedata()
    {
        $this->form_validation->set_rules('name','Name','required');
        $this->form_validation->set_rules('address','Address','required');
        $this->form_validation->set_rules('email','Email','required');
        $this->form_validation->set_rules('password','Password','required|max_length[6]');
        if($this->form_validation->run())
        {
        $name=$this->input->post("name");
        $address=$this->input->post("address");
        $email=$this->input->post("email");
        $password=$this->input->post("password");
        $filename=$_FILES['upoloadfile']['name'];
        $tempname=$_FILES['upoloadfile']['tmp_name'];
        $folder='image/'.$filename;
        move_uploaded_file($tempname,$folder);
        $data=array("name"=>$name,"address"=>$address,"email"=>$email,"password"=>$password,"image"=>$folder);
        $this->Helloqb_Model->saverecord($data);
        // $this->load->view("login");
        return redirect("login");
        }
        else
        {
            // return redirect("login/register");
            $this->load->view("forminsert");
        }
    }
    function hellodata()
    {
        echo "Hello World";
    }
}

?>