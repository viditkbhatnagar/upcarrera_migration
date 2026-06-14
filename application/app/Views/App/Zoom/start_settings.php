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
                var CLIENT_ID = "LyacJt1HRuCp_H7r_mTuAg";
                var CLIENT_SECRET = "H3oOe2w4VgSJYq2cU34uqLdHRyB03X1r";
                var MEETING_NUMBER = "2649782883";
                var MEETING_PASS = "12345";

                var JOIN_URL = "<?=base_url('zoom/meeting/')?>";
                var USER_NAME = "<?=base64_encode('Tuit Online')?>"; // BASE 64 ENCODED
                var ROLE = "1"; //1 FOR HOST 0 FOR ATTEND, USE 0 FOR STUDENTS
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
                    console.log(res);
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
