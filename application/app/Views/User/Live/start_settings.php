<?php 
    // $user = $this->db->get_where('users', ['id' => $_SESSION['user_id']])->row_array();

?>
<script type="text/javascript">
    window.addEventListener("DOMContentLoaded", function (event) {
      console.log("DOM fully loaded and parsed");
      websdkready();
    });

    function websdkready() {
        console.log("checkSystemRequirements");
        console.log(JSON.stringify(ZoomMtg.checkSystemRequirements()));

        ZoomMtg.preLoadWasm(); // pre download wasm file to save time.
        <?php
            if (isset($live_settings) && ($live_class)){
                ?>
                var CLIENT_ID = "<?=$live_settings['api_client_id']?>";
                var CLIENT_SECRET = "<?=$live_settings['api_client_secret']?>";
                var MEETING_NUMBER = "<?=$live_class['zoom_id']?>";
                var MEETING_PASS = "<?=$live_class['password']?>";

                var JOIN_URL = "<?=base_url('app/live/meeting/')?>";
                var USER_NAME = "<?=base64_encode($user['name'])?>"; // BASE 64 ENCODED
                var ROLE = "0"; //1 FOR HOST 0 FOR ATTEND, USE 0 FOR STUDENTS
                <?php
            }
        ?>

        

        generateSignature();

        function generateSignature() {
            var meeting_config = {
                'china' : "0",
                'email' : "",
                'lang' : "en-US",
                'mn' : MEETING_NUMBER,
                'name' : USER_NAME,
                'pwd' : MEETING_PASS,
                'role' : ROLE,
            };

            var signature = ZoomMtg.generateSDKSignature({
                meetingNumber: meeting_config.mn,
                sdkKey: CLIENT_ID,
                sdkSecret: CLIENT_SECRET,
                role: meeting_config.role,
                success: function (res) {
                    console.log('Res:  ' + res);
                    meeting_config.signature = res;
                    meeting_config.sdkKey = CLIENT_ID;
                    var joinUrl = JOIN_URL + "?preview=<?=$_GET['preview'] ?? 0?>&" + testTool.serialize(meeting_config);
                    console.log(meeting_config);
                    console.log(joinUrl);
                    // window.open(joinUrl, "_blank");
                    window.location.href = joinUrl;
                },
            });
        }
    }
</script>