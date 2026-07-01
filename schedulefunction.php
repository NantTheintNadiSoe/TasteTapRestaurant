<?php 

function IndexOf($ScheduleCode)
    {
        include('connect.php'); 
        $select="SELECT * FROM schedule s,scheduledetails sd
         where s.ScheduleCode=sd.ScheduleCode
         and s.ScheduleCode='$schedulecode'";
        $query=mysqli_query($connect,$select);
        $count=mysqli_num_rows($query);
        if(!isset($_SESSION['Schedule_Function'])) 
        {
            return -1;
        }
        if(isset($_SESSION['Schedule_Function'])) 
        {
            $size=count($_SESSION['Schedule_Function']);
            if ($size < 1) 
            {
                return -1;
            }
            else
            {
                for ($i=0; $i < $size; $i++) 
                { 
                    if($ScheduleCode == $_SESSION['Schedule_Function'][$i]['ScheduleCode']) 
                    {
                        return $i;
                    }
                }
                return -1;
            }
        }
    }

 ?>