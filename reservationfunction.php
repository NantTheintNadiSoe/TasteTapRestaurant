<?php 

function IndexOf($ReservationCode)
    {
        include('connect.php'); 
        $select="SELECT * FROM reservations r,reservationdetail rd
         where r.ReservationCode=rd.ReservationCode
         and r.ReservationCode='$reservationID'";
        $query=mysqli_query($connect,$select);
        $count=mysqli_num_rows($query);
        if(!isset($_SESSION['Reservation_Function'])) 
        {
            return -1;
        }
        if(isset($_SESSION['Reservation_Function'])) 
        {
            $size=count($_SESSION['Reservation_Function']);
            if ($size < 1) 
            {
                return -1;
            }
            else
            {
                for ($i=0; $i < $size; $i++) 
                { 
                    if($ReservationCode == $_SESSION['Reservation_Function'][$i]['ReservationCode']) 
                    {
                        return $i;
                    }
                }
                return -1;
            }
        }
    }

 ?>