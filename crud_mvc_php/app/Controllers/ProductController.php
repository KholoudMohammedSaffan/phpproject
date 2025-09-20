<?php 
    class ProductController
    {
        public function index()
        {
           // echo"Products";

           $db = new Product() ;
           $data['products'] = $db->getAllProducts();

           View::load('product/index' , $data);
        }

        public function add()
        {
            View::load('product/add');
        }


        public function store()
    {
        if(isset($_POST['submit']))
        {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $qty = $_POST['qty'];

         $data = Array ("name" => $name,
         "price" => $price ,
         "description" => $description,
         "qty" => $qty) ;

         $db = new Product() ;
          if($db->insertProduct($data))
          {
            View::load("product/add",["success"=>"Data created successfully"]) ;
          }

        }
        else 
        {
            View::load("product/add") ;
        }
    }


    public function edit($id)
    {
        $db = new Product() ;   
        if($db->getRow($id))
        {
            $data['row']= $db->getRow($id) ;
            View::load('product/edit',$data);
        }
        else
        {
            echo "Error";
        }
        
    }



    public function update($id)
    {
        $db = new Product();
        if(isset($_POST['submit']))
        {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $qty = $_POST['qty'];

         $dataInsert = Array ("name" => $name,
         "price" => $price ,
         "description" => $description,
         "qty" => $qty) ;

         $db = new Product() ;
          if($db-> updateProduct($id,$dataInsert))
          {
            View::load("product/edit",["success"=>"Data updated successfully",'row'=>$db->getRow($id)]) ;
          }

        }
        else 
        {
            View::load("product/edit",['row'=>$db->getRow($id)]) ;
        }
    }



    public function delete($id)
    {
        $db = new Product() ;
        if($db-> deleteProduct($id))
            {
                View::load("product/delete");
            } 
            else{
                echo"Error";
            }
        
    }
}
?>