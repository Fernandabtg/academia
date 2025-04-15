<div class="footer">  
    <footer id="footerhome" class="footerInfo">
        <div style="height:20px;border-width:0;color:<?= GTS_CONFIG_ENV["secondary_color"] ?>;background-color:<?= GTS_CONFIG_ENV["secondary_color"] ?>">
        </div>
        <p style="padding-top:15px;"><strong>Copyright &copy; ADM - <?= date('Y'); ?>.</strong></p>
        <p>
           
        </p>
        <p style="margin-bottom: 0;padding-bottom:20px;"></p>
    </footer>
</div>
<style>
    #footerhome {
        position: absolute;
        text-align: center;
        background: white;
        width: 100%;
        bottom: 0;
        left: 0;   
    }

    @media only screen and (max-width: 768px) {
        p {
            padding: 0 5%;
        }
    }
</style>