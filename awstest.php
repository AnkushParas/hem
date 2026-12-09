<?php
require 'vendor/autoload.php';

use Aws\SecretsManager\SecretsManagerClient;
use Aws\Exception\AwsException;

$region = 'us-east-1';          // e.g. 'us-east-1'
$secretName = 'production-highenergymind'; // e.g. 'MyApp/DBPassword'

$client = new SecretsManagerClient([
    'version' => 'latest',
    'region'  => $region,
    // No 'credentials' param needed — SDK uses IAM role automatically
]);

try {
    $result = $client->getSecretValue([
        'SecretId' => $secretName,
    ]);
    
    if (isset($result['SecretString'])) {
        $secret = $result['SecretString'];
        echo "Secret String:\n";
        echo $secret;
    } else {
        // Secret is binary
        $secret = base64_decode($result['SecretBinary']);
        echo "Secret Binary:\n";
        echo $secret;
    }
} catch (AwsException $e) {
    echo "Error retrieving secret: " . $e->getAwsErrorMessage();
}

