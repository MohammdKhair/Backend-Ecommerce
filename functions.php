<?php

define("MB", 1048576);

function filterRequest($requestname)
{
    return  htmlspecialchars(strip_tags($_POST[$requestname]));
}

function getAllData($table, $where = null, $values = null, $json = true)
{
    global $con;
    $data = array();
    if ($where == null) {
        $stmt = $con->prepare("SELECT  * FROM $table ");
    } else {
        $stmt = $con->prepare("SELECT  * FROM $table WHERE   $where ");
    }
    $stmt->execute($values);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $count  = $stmt->rowCount();
    if ($json == true) {
        if ($count > 0) {
            echo json_encode(array("status" => "success", "data" => $data));
        } else {
            echo json_encode(array("status" => "failure"));
        }
        return $count;
    } else {
        if ($count > 0) {
            return $data;
        } else {
            return array("status" => "failure");
        }
    }
}

function getData($table, $where = null, $values = null, $json = true)
{
    global $con;
    $data = array();
    $stmt = $con->prepare("SELECT  * FROM $table WHERE  $where ");
    $stmt->execute($values);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    $count  = $stmt->rowCount();
    if ($json == true) {
        if ($count > 0) {
            echo json_encode(array("status" => "success", "data" => $data));
        } else {
            echo json_encode(array("status" => "failure"));
        }
    } else {
        return $count;
    }
}

function insertData($table, $data, $json = true)
{
    global $con;
    foreach ($data as $field => $v)
        $ins[] = ':' . $field;
    $ins = implode(',', $ins);
    $fields = implode(',', array_keys($data));
    $sql = "INSERT INTO $table ($fields) VALUES ($ins)";

    $stmt = $con->prepare($sql);
    foreach ($data as $f => $v) {
        $stmt->bindValue(':' . $f, $v);
    }
    $stmt->execute();
    $count = $stmt->rowCount();
    if ($json == true) {
        if ($count > 0) {
            echo json_encode(array("status" => "success"));
        } else {
            echo json_encode(array("status" => "failure"));
        }
    }
    return $count;
}


function updateData($table, $data, $where, $json = true)
{
    global $con;
    $cols = array();
    $vals = array();

    foreach ($data as $key => $val) {
        $vals[] = "$val";
        $cols[] = "`$key` =  ? ";
    }
    $sql = "UPDATE $table SET " . implode(', ', $cols) . " WHERE $where";

    $stmt = $con->prepare($sql);
    $stmt->execute($vals);
    $count = $stmt->rowCount();
    if ($json == true) {
        if ($count > 0) {
            echo json_encode(array("status" => "success"));
        } else {
            echo json_encode(array("status" => "failure"));
        }
    }
    return $count;
}

function deleteData($table, $where, $json = true)
{
    global $con;
    $stmt = $con->prepare("DELETE FROM $table WHERE $where");
    $stmt->execute();
    $count = $stmt->rowCount();
    if ($json == true) {
        if ($count > 0) {
            echo json_encode(array("status" => "success"));
        } else {
            echo json_encode(array("status" => "failure"));
        }
    }
    return $count;
}

function imageUpload($dir, $imageRequest)
{
    global $msgError;
    if (isset($_FILES[$imageRequest])) {
        $imagename  = rand(1000, 10000) . $_FILES[$imageRequest]['name'];
        $imagetmp   = $_FILES[$imageRequest]['tmp_name'];
        $imagesize  = $_FILES[$imageRequest]['size'];
        $allowExt   = array("jpg", "png", "gif", "mp3", "pdf", "svg");
        $strToArray = explode(".", $imagename);
        $ext        = end($strToArray);
        $ext        = strtolower($ext);

        if (!empty($imagename) && !in_array($ext, $allowExt)) {
            $msgError = "EXT";
        }
        if ($imagesize > 4 * MB) {
            $msgError = "size";
        }
        if (empty($msgError)) {
            move_uploaded_file($imagetmp, $dir . "/" . $imagename);
            return $imagename;
        } else {
            //echo json_encode(array("msgError" => $msgError));
            return "fail";
        }
    } else {
        return "empty";
    }
}



function deleteFile($dir, $imagename)
{
    if (file_exists($dir . "/" . $imagename)) {
        unlink($dir . "/" . $imagename);
    }
}

function checkAuthenticate()
{
    if (isset($_SERVER['PHP_AUTH_USER'])  && isset($_SERVER['PHP_AUTH_PW'])) {
        if ($_SERVER['PHP_AUTH_USER'] != "wael" ||  $_SERVER['PHP_AUTH_PW'] != "wael12345") {
            header('WWW-Authenticate: Basic realm="My Realm"');
            header('HTTP/1.0 401 Unauthorized');
            echo 'Page Not Found';
            exit;
        }
    } else {
        exit;
    }

    // End 
}


function   printFailure($message = "none")
{
    echo json_encode(array("status" => "failure", "message" => $message));
}

function   printSuccess($message = "none")
{
    echo json_encode(array("status" => "success", "message" => $message));
}

function result($count)
{
    if ($count > 0) {
        printSuccess();
    } else {
        printFailure();
    }
}

function sendEmail($to, $title, $body)
{
    $header = "From: support@mohammedkhair.com " . "\n" . "CC: mohamedsbini@gmail.com";
    mail($to, $title, $body, $header);
}

function getFirebaseAccessToken()
{
    // بيانات Service Account من Firebase
    $serviceAccount = [
        "type" => "service_account",
        "project_id" => "ecommerce-78a79",
        "private_key_id" => "5e9b55fdc64982dd72db52a574f93e8bcf627ef0",
        "private_key" => "-----BEGIN PRIVATE KEY-----\nMIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCsvwSMQz7bwp5X\nmSkbIfNkSzAbCnOb/IEpdhvauAn9g2ttzz29D5X5c7laNVhm89Xx+I5mgvVmDDXH\nquxyS0psFXIRulKlXVxR56CPNdAvsavCDVdPIakrdLAd+0d9ZnlngfmiyzTrcU/V\nhvd0A/jwQYJ3SLCnjhA/n+zNrGsT1K1JDSZ2GokO5/Hz9EoD7qssOqkPb0A/Hhnu\nFTBDfwdrXfh40fr9vl8VjmVPAQnp8y2U6r5xczObvP3MikvG5wm9I52/NQY9h+m5\nZyqF/7S6Y8AGvGheMBp25cd7L+/S8FFg3VWNmkx761rNIFwubvdP+YB+ck8Dapce\nw1ZJ/Lf3AgMBAAECggEAB5651VvqvwKOvecy8+dyCLhctiYayT61Ga/VhlnWeeNC\n6So3fj7FZWCpFegl9LBIfYkVrYisPW2Zi+XzXfdP5jMxy32r2obRk7b6gcsS/VkO\nHLk+S50fxxALA1MxjB0YXGwl4c2TejUaeG6gyNsm6XgF8UdET0K7jXup8V/r3CwC\nMpVMc+htj3IWfNM5HK4vjQt60FFSyKoDkGfYn2HsYUDAFaOzAK0GsscaOTxMjdIx\n1VLLRcnDEf8SosB2PjH8yGh1dxeh0asqlfJtw91KQRevIdUnrR1FeLae64WnY/J7\nOAfFZOZud5PSvzth/iN1lDTofX4liSIZJ6t3IC2kwQKBgQDeRXQUzp0hEt8cwyLW\nAWumjpfvDc+lwUWforUQjupmE9cy546rGbbeomSuUqZtS5maFqA0iQWxAF7iOttU\nb7rJdlCjTrJOf1yxXKqvToubfSGZjHC308xWiFQEs91h1gc/711VR43bu8RyciwU\nMIXqRVq7Ab7WRbDPOcfBnsdgYwKBgQDG9arM9W9+eOCzJ1QNCep1zpIfjgp+n1xi\n1LOglCdkdTZoZAoQ1vP6kwsyKGhEhXj4hOa59w1YehMvDN5oOm3OhdxgTLPGsqZu\njhNKCRIdohHklqO5GS7Ka/wvr8wEeb/9IJpw4uqWqrJDFeMbKWobPVekPGtUi9ie\nxyRC0AK8XQKBgQCjhQkPPamPaWjGqjB4rHbcA892yPxYf0WPWY5Hbjy3eCU7h+sH\nqVVFmMblEFzrz1Bjcf3OaHfNbe5gFNjC16fdCrPsULsQ0NYKjZfsfKZsb7RGWHGc\na67KgmT9SK23ilOvD5PkZ03Pt+WgJKqU99WtMfS7217gGEkpSuLQaNVY7QKBgG0W\nM5DvHTON2T3BWX9QqYHwQgQVIEHu5Hu3vclUkgitj6hK+Y3kHZ+M0f2tVAYF3J7+\nV3ctMt8JB82rU6J4Ls6mbH9MbuGKAGDrez4DnTAsNX1M7vXFDfekn4AR9l2Z159V\nKfitIgx8CQNpU70HxwqqZoxBKGQRzTK5Y3NSk71tAoGAChE5oF9OcXX5g0j9DoGY\nZd4vHRU6WhDsGb5HHkP0518hCjSuJZxU0+5ndwVa0+6IlX0MQ9W0kCGj9Jy84W7x\nc8SPkvGRuhuiHQ3J8Mwd/XSb0NV+UVL/untEmWqTb33yP0eMcq9AJK/+Nl9fnT37\nelexcvTGMk9kn6dDqgpn9WU=\n-----END PRIVATE KEY-----\n",
        "client_email" => "firebase-adminsdk-47n6z@ecommerce-78a79.iam.gserviceaccount.com",
        "client_id" => "104721448358009932933",
        "auth_uri" => "https://accounts.google.com/o/oauth2/auth",
        "token_uri" => "https://oauth2.googleapis.com/token",
        "auth_provider_x509_cert_url" => "https://www.googleapis.com/oauth2/v1/certs",
        "client_x509_cert_url" => "https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk-47n6z%40ecommerce-78a79.iam.gserviceaccount.com"
    ];

    // Scopes المطلوبة
    $scopes = [
        "https://www.googleapis.com/auth/userinfo.email",
        "https://www.googleapis.com/auth/firebase.database",
        "https://www.googleapis.com/auth/firebase.messaging"
    ];

    // إنشاء JWT Claim
    $now = time();
    $expires = $now + 3600; // صلاحية ساعة واحدة

    $jwtHeader = [
        "alg" => "RS256",
        "typ" => "JWT"
    ];

    $jwtClaim = [
        "iss" => $serviceAccount['client_email'],
        "scope" => implode(' ', $scopes),
        "aud" => $serviceAccount['token_uri'],
        "exp" => $expires,
        "iat" => $now
    ];

    // ترميز JWT
    $encodedHeader = base64UrlEncode(json_encode($jwtHeader));
    $encodedClaim = base64UrlEncode(json_encode($jwtClaim));
    $signingInput = $encodedHeader . '.' . $encodedClaim;

    // توقيع JWT باستخدام المفتاح الخاص
    $signature = '';
    $privateKey = $serviceAccount['private_key'];

    openssl_sign($signingInput, $signature, $privateKey, OPENSSL_ALGO_SHA256);
    $encodedSignature = base64UrlEncode($signature);

    $jwt = $signingInput . '.' . $encodedSignature;

    // طلب Access Token
    $tokenUrl = $serviceAccount['token_uri'];
    $postData = [
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt
    ];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $tokenUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($postData),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/x-www-form-urlencoded'
        ],
        CURLOPT_TIMEOUT => 30
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['success' => false, 'error' => 'cURL Error: ' . $error];
    }

    $tokenData = json_decode($response, true);

    if (isset($tokenData['access_token'])) {
        return [
            'success' => true,
            'access_token' => $tokenData['access_token'],
            'expires_in' => $tokenData['expires_in'],
            'token_type' => $tokenData['token_type']
        ];
    } else {
        return [
            'success' => false,
            'error' => $tokenData['error'] ?? 'Unknown error',
            'error_description' => $tokenData['error_description'] ?? ''
        ];
    }
}

// دالة مساعدة لترميز Base64 URL Safe
function base64UrlEncode($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function sendGCM($title, $message, $topic, $pageid, $pagename)
{
    $tokenResult = getFirebaseAccessToken();

    if (!$tokenResult['success']) {
        return ['success' => false, 'error' => 'Failed to get access token: ' . $tokenResult['error']];
    }

    $accessToken = $tokenResult['access_token'];

    $url = 'https://fcm.googleapis.com/v1/projects/ecommerce-78a79/messages:send';

    $fields = array(
        'message' => array(
            "topic" => $topic,
            'notification' => array(
                'body' => $message,
                'title' => $title,

            ),
            'android' => array(
                'notification' => array(
                    "notification_priority" => "PRIORITY_MAX",
                    "sound" => "default",
                ),
            ),
            'apns' => array(
                'payload' => array(
                    'aps' => array(
                        "content_available" => true
                    )
                )
            ),
            'data' => array(
                "pageid" => $pageid,
                "pagename" => $pagename,
                "click_action" => "FLUTTER_NOTIFICATION_CLICK"
            )
        )
    );

    $headers = array(
        "Authorization: Bearer " . $accessToken,
        "Content-Type: application/json",
    );

    $fields = json_encode($fields);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => $fields,
        CURLOPT_HTTPHEADER => $headers,
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        // echo "cURL Error #:" . $err;
    } else {
        //echo $response;
    }
}

function insertNotification($title, $body, $usersid, $topic, $pageid, $pagename)
{
    global $con;
    $stmt = $con->prepare("INSERT INTO `notification`(`notification_title`, `notification_body`, `notification_usersid`) VALUES (? ,? ,?)");
    $stmt->execute(array($title, $body, $usersid));
    sendGCM($title, $body, $topic, $pageid, $pagename);
    $count = $stmt->rowCount();
    return $count;
}
