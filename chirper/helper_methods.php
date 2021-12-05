<?php

    function top_bar()
    {
        echo<<<_END
        <div className="topbar" style="font-weight: bold; font-size: 30px;">
            <a href='home.php'>Chirper</a>
            <div style="float:right">
                <a href='settings.php' style="margin:20px;">Settings</a>
                <a href='profile.php'>Profile</a>
            </div>
            
        </div>
        _END;
    }

?>