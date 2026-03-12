<?php











namespace Composer;

use Composer\Semver\VersionParser;






class InstalledVersions
{
private static $installed = array (
  'root' => 
  array (
    'pretty_version' => '1.0.0+no-version-set',
    'version' => '1.0.0.0',
    'aliases' => 
    array (
    ),
    'reference' => NULL,
    'name' => '__root__',
  ),
  'versions' => 
  array (
    '__root__' => 
    array (
      'pretty_version' => '1.0.0+no-version-set',
      'version' => '1.0.0.0',
      'aliases' => 
      array (
      ),
      'reference' => NULL,
    ),
    'bacon/bacon-qr-code' => 
    array (
      'pretty_version' => '1.0.3',
      'version' => '1.0.3.0',
      'aliases' => 
      array (
      ),
      'reference' => '5a91b62b9d37cee635bbf8d553f4546057250bee',
    ),
    'bigfish/pdf417' => 
    array (
      'pretty_version' => '0.3.0',
      'version' => '0.3.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '481b7b890371b6ebaa9cd872e019593eb189f255',
    ),
    'composer/package-versions-deprecated' => 
    array (
      'pretty_version' => '1.11.99.1',
      'version' => '1.11.99.1',
      'aliases' => 
      array (
      ),
      'reference' => '7413f0b55a051e89485c5cb9f765fe24bb02a7b6',
    ),
    'doctrine/annotations' => 
    array (
      'pretty_version' => '1.11.1',
      'version' => '1.11.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'ce77a7ba1770462cd705a91a151b6c3746f9c6ad',
    ),
    'doctrine/inflector' => 
    array (
      'pretty_version' => '1.4.3',
      'version' => '1.4.3.0',
      'aliases' => 
      array (
      ),
      'reference' => '4650c8b30c753a76bf44fb2ed00117d6f367490c',
    ),
    'doctrine/instantiator' => 
    array (
      'pretty_version' => '1.4.0',
      'version' => '1.4.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'd56bf6102915de5702778fe20f2de3b2fe570b5b',
    ),
    'doctrine/lexer' => 
    array (
      'pretty_version' => '1.2.1',
      'version' => '1.2.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'e864bbf5904cb8f5bb334f99209b48018522f042',
    ),
    'endroid/qr-code' => 
    array (
      'pretty_version' => '2.5.0',
      'version' => '2.5.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'a9a57ab57ac75928fcdcfb2a71179963ff6fe573',
    ),
    'fig/http-message-util' => 
    array (
      'pretty_version' => '1.1.5',
      'version' => '1.1.5.0',
      'aliases' => 
      array (
      ),
      'reference' => '9d94dc0154230ac39e5bf89398b324a86f63f765',
    ),
    'guzzlehttp/guzzle' => 
    array (
      'pretty_version' => '6.2.2',
      'version' => '6.2.2.0',
      'aliases' => 
      array (
      ),
      'reference' => 'ebf29dee597f02f09f4d5bbecc68230ea9b08f60',
    ),
    'guzzlehttp/promises' => 
    array (
      'pretty_version' => 'v1.3.1',
      'version' => '1.3.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'a59da6cf61d80060647ff4d3eb2c03a2bc694646',
    ),
    'guzzlehttp/psr7' => 
    array (
      'pretty_version' => '1.3.1',
      'version' => '1.3.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '5c6447c9df362e8f8093bda8f5d8873fe5c7f65b',
    ),
    'hyperf/command' => 
    array (
      'pretty_version' => 'v1.1.32',
      'version' => '1.1.32.0',
      'aliases' => 
      array (
      ),
      'reference' => '7dc5734aa60748c08efc5fb8d4671f73d8a4804e',
    ),
    'hyperf/config' => 
    array (
      'pretty_version' => 'v1.1.26',
      'version' => '1.1.26.0',
      'aliases' => 
      array (
      ),
      'reference' => '8b882c9e057544a62fda130a272938be3f9784ef',
    ),
    'hyperf/contract' => 
    array (
      'pretty_version' => 'v1.1.32',
      'version' => '1.1.32.0',
      'aliases' => 
      array (
      ),
      'reference' => '796ba16e61dd904332dc336ae6861f397ae658be',
    ),
    'hyperf/di' => 
    array (
      'pretty_version' => 'v1.1.29',
      'version' => '1.1.29.0',
      'aliases' => 
      array (
      ),
      'reference' => '8935c54dedd0890f2c6224ae032f8a3c22f3b2d3',
    ),
    'hyperf/dispatcher' => 
    array (
      'pretty_version' => 'v1.1.26',
      'version' => '1.1.26.0',
      'aliases' => 
      array (
      ),
      'reference' => '0a20af0373f3a59901719ef568eb95d55eef27eb',
    ),
    'hyperf/event' => 
    array (
      'pretty_version' => 'v1.1.26',
      'version' => '1.1.26.0',
      'aliases' => 
      array (
      ),
      'reference' => 'bd9dc52c2cb99c90058a7ddc828b93777d8d92b8',
    ),
    'hyperf/exception-handler' => 
    array (
      'pretty_version' => 'v1.1.31',
      'version' => '1.1.31.0',
      'aliases' => 
      array (
      ),
      'reference' => '17cdfb50071adfcb0c84851523033edef2b874c1',
    ),
    'hyperf/framework' => 
    array (
      'pretty_version' => 'v1.1.27',
      'version' => '1.1.27.0',
      'aliases' => 
      array (
      ),
      'reference' => 'a41468dafd35e65bed13a6daf94cff574df55ee3',
    ),
    'hyperf/http-message' => 
    array (
      'pretty_version' => 'v1.1.26',
      'version' => '1.1.26.0',
      'aliases' => 
      array (
      ),
      'reference' => '932f25bbadc03056baf631e4ce9a9e5bfbb5900e',
    ),
    'hyperf/http-server' => 
    array (
      'pretty_version' => 'v1.1.29',
      'version' => '1.1.29.0',
      'aliases' => 
      array (
      ),
      'reference' => 'e8704f7da13b3b3ece71e3b4013f4d2fd9352334',
    ),
    'hyperf/nano' => 
    array (
      'pretty_version' => 'v1.0.0',
      'version' => '1.0.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '0a1cfa2cfe28fb06b20038d8ebb41e9ec55af61f',
    ),
    'hyperf/server' => 
    array (
      'pretty_version' => 'v1.1.32',
      'version' => '1.1.32.0',
      'aliases' => 
      array (
      ),
      'reference' => '2c9bbc5ba7a918a82f165f3b17230ffeef4ed012',
    ),
    'hyperf/utils' => 
    array (
      'pretty_version' => 'v1.1.31',
      'version' => '1.1.31.0',
      'aliases' => 
      array (
      ),
      'reference' => '5cbe38b7c114d3384ec16dfbf8c903074b0c3ba7',
    ),
    'imagine/imagine' => 
    array (
      'pretty_version' => 'v0.7.1',
      'version' => '0.7.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'a9a702a946073cbca166718f1b02a1e72d742daa',
    ),
    'intervention/image' => 
    array (
      'pretty_version' => '2.4.1',
      'version' => '2.4.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '3603dbcc9a17d307533473246a6c58c31cf17919',
    ),
    'jean85/pretty-package-versions' => 
    array (
      'pretty_version' => '1.5.1',
      'version' => '1.5.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'a917488320c20057da87f67d0d40543dd9427f7a',
    ),
    'jetbrains/phpstorm-stubs' => 
    array (
      'pretty_version' => 'v2019.3',
      'version' => '2019.3.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '883b6facd78e01c0743b554af86fa590c2573f40',
    ),
    'khanamiryan/qrcode-detector-decoder' => 
    array (
      'pretty_version' => '1.0.1',
      'version' => '1.0.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '4ff2f14006930631ed30f0d15da72b032c96bc0a',
    ),
    'laminas/laminas-mime' => 
    array (
      'pretty_version' => '2.7.4',
      'version' => '2.7.4.0',
      'aliases' => 
      array (
      ),
      'reference' => 'e45a7d856bf7b4a7b5bd00d6371f9961dc233add',
    ),
    'laminas/laminas-stdlib' => 
    array (
      'pretty_version' => '3.2.1',
      'version' => '3.2.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '2b18347625a2f06a1a485acfbc870f699dbe51c6',
    ),
    'laminas/laminas-zendframework-bridge' => 
    array (
      'pretty_version' => '1.1.1',
      'version' => '1.1.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '6ede70583e101030bcace4dcddd648f760ddf642',
    ),
    'mongodb/mongodb' => 
    array (
      'pretty_version' => '1.8.0',
      'version' => '1.8.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '953dbc19443aa9314c44b7217a16873347e6840d',
    ),
    'myclabs/php-enum' => 
    array (
      'pretty_version' => '1.5.2',
      'version' => '1.5.2.0',
      'aliases' => 
      array (
      ),
      'reference' => '3ed7088cfd0a0e06534b7f8b0eee82acea574fac',
    ),
    'nelexa/zip' => 
    array (
      'pretty_version' => '3.1.12',
      'version' => '3.1.12.0',
      'aliases' => 
      array (
      ),
      'reference' => 'ca068fa78ff37db9bce0064aed0297079587f43b',
    ),
    'nikic/fast-route' => 
    array (
      'pretty_version' => 'v1.3.0',
      'version' => '1.3.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '181d480e08d9476e61381e04a71b34dc0432e812',
    ),
    'nikic/php-parser' => 
    array (
      'pretty_version' => 'v4.10.3',
      'version' => '4.10.3.0',
      'aliases' => 
      array (
      ),
      'reference' => 'dbe56d23de8fcb157bbc0cfb3ad7c7de0cfb0984',
    ),
    'ocramius/package-versions' => 
    array (
      'replaced' => 
      array (
        0 => '1.11.99',
      ),
    ),
    'paragonie/random_compat' => 
    array (
      'pretty_version' => 'v2.0.12',
      'version' => '2.0.12.0',
      'aliases' => 
      array (
      ),
      'reference' => '258c89a6b97de7dfaf5b8c7607d0478e236b04fb',
    ),
    'php-di/phpdoc-reader' => 
    array (
      'pretty_version' => '2.2.1',
      'version' => '2.2.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '66daff34cbd2627740ffec9469ffbac9f8c8185c',
    ),
    'phpdocumentor/reflection-common' => 
    array (
      'pretty_version' => '2.2.0',
      'version' => '2.2.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '1d01c49d4ed62f25aa84a747ad35d5a16924662b',
    ),
    'phpdocumentor/reflection-docblock' => 
    array (
      'pretty_version' => '5.2.2',
      'version' => '5.2.2.0',
      'aliases' => 
      array (
      ),
      'reference' => '069a785b2141f5bcf49f3e353548dc1cce6df556',
    ),
    'phpdocumentor/type-resolver' => 
    array (
      'pretty_version' => '1.4.0',
      'version' => '1.4.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '6a467b8989322d92aa1c8bf2bebcc6e5c2ba55c0',
    ),
    'phpmailer/phpmailer' => 
    array (
      'pretty_version' => 'v5.2.24',
      'version' => '5.2.24.0',
      'aliases' => 
      array (
      ),
      'reference' => '22d04c6a58145a244696f3f254c1875aa653b26a',
    ),
    'phpoption/phpoption' => 
    array (
      'pretty_version' => '1.7.5',
      'version' => '1.7.5.0',
      'aliases' => 
      array (
      ),
      'reference' => '994ecccd8f3283ecf5ac33254543eb0ac946d525',
    ),
    'picqer/php-barcode-generator' => 
    array (
      'pretty_version' => 'v0.2.2',
      'version' => '0.2.2.0',
      'aliases' => 
      array (
      ),
      'reference' => 'f754cbd592f3131af144dfcc6a3090fd0f6d1793',
    ),
    'psr/container' => 
    array (
      'pretty_version' => '1.0.0',
      'version' => '1.0.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'b7ce3b176482dbbc1245ebf52b181af44c2cf55f',
    ),
    'psr/event-dispatcher' => 
    array (
      'pretty_version' => '1.0.0',
      'version' => '1.0.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'dbefd12671e8a14ec7f180cab83036ed26714bb0',
    ),
    'psr/http-message' => 
    array (
      'pretty_version' => '1.0.1',
      'version' => '1.0.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'f6561bf28d520154e4b0ec72be95418abe6d9363',
    ),
    'psr/http-message-implementation' => 
    array (
      'provided' => 
      array (
        0 => '1.0',
      ),
    ),
    'psr/http-server-handler' => 
    array (
      'pretty_version' => '1.0.1',
      'version' => '1.0.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'aff2f80e33b7f026ec96bb42f63242dc50ffcae7',
    ),
    'psr/http-server-middleware' => 
    array (
      'pretty_version' => '1.0.1',
      'version' => '1.0.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '2296f45510945530b9dceb8bcedb5cb84d40c5f5',
    ),
    'psr/log' => 
    array (
      'pretty_version' => '1.1.3',
      'version' => '1.1.3.0',
      'aliases' => 
      array (
      ),
      'reference' => '0f73288fd15629204f9d42b7055f72dacbe811fc',
    ),
    'psr/log-implementation' => 
    array (
      'provided' => 
      array (
        0 => '1.0',
      ),
    ),
    'roave/better-reflection' => 
    array (
      'pretty_version' => '4.3.0',
      'version' => '4.3.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'aa017e698b47feed410721f3d20e2bacfcba59d5',
    ),
    'roave/signature' => 
    array (
      'pretty_version' => '1.1.0',
      'version' => '1.1.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'c4e8a59946bad694ab5682a76e7884a9157a8a2c',
    ),
    'robrichards/xmlseclibs' => 
    array (
      'pretty_version' => '2.0.1',
      'version' => '2.0.1.0',
      'aliases' => 
      array (
      ),
      'reference' => '53bb1e9cae490a8f93af41bd9df6ea897161ca05',
    ),
    'sabre/uri' => 
    array (
      'pretty_version' => '2.1.0',
      'version' => '2.1.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '962b4b4b42738e80c0824db26197b56f60c3ca50',
    ),
    'sabre/xml' => 
    array (
      'pretty_version' => '2.0.0',
      'version' => '2.0.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '054292959a1f2b64c10c9c7a03a816ba1872b8a3',
    ),
    'symfony/console' => 
    array (
      'pretty_version' => 'v4.4.17',
      'version' => '4.4.17.0',
      'aliases' => 
      array (
      ),
      'reference' => 'c8e37f6928c19816437a4dd7bf16e3bd79941470',
    ),
    'symfony/finder' => 
    array (
      'pretty_version' => 'v4.4.17',
      'version' => '4.4.17.0',
      'aliases' => 
      array (
      ),
      'reference' => '9f1d1d883b79a91ef320c0c6e803494e042ef36e',
    ),
    'symfony/inflector' => 
    array (
      'pretty_version' => 'v3.4.8',
      'version' => '3.4.8.0',
      'aliases' => 
      array (
      ),
      'reference' => '217fa0f0e8fce417bd225e4195b12c56e87273a8',
    ),
    'symfony/options-resolver' => 
    array (
      'pretty_version' => 'v3.4.8',
      'version' => '3.4.8.0',
      'aliases' => 
      array (
      ),
      'reference' => 'f3109a6aedd20e35c3a33190e932c2b063b7b50e',
    ),
    'symfony/polyfill-ctype' => 
    array (
      'pretty_version' => 'v1.20.0',
      'version' => '1.20.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'f4ba089a5b6366e453971d3aad5fe8e897b37f41',
    ),
    'symfony/polyfill-mbstring' => 
    array (
      'pretty_version' => 'v1.20.0',
      'version' => '1.20.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '39d483bdf39be819deabf04ec872eb0b2410b531',
    ),
    'symfony/polyfill-php70' => 
    array (
      'pretty_version' => 'v1.7.0',
      'version' => '1.7.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '3532bfcd8f933a7816f3a0a59682fc404776600f',
    ),
    'symfony/polyfill-php73' => 
    array (
      'pretty_version' => 'v1.20.0',
      'version' => '1.20.0.0',
      'aliases' => 
      array (
      ),
      'reference' => '8ff431c517be11c78c48a39a66d37431e26a6bed',
    ),
    'symfony/polyfill-php80' => 
    array (
      'pretty_version' => 'v1.20.0',
      'version' => '1.20.0.0',
      'aliases' => 
      array (
      ),
      'reference' => 'e70aa8b064c5b72d3df2abd5ab1e90464ad009de',
    ),
    'symfony/property-access' => 
    array (
      'pretty_version' => 'v3.4.8',
      'version' => '3.4.8.0',
      'aliases' => 
      array (
      ),
      'reference' => 'a6e8c778b220dfd5cd5f5dcb09f87ee232dd608a',
    ),
    'symfony/service-contracts' => 
    array (
      'pretty_version' => 'v1.1.9',
      'version' => '1.1.9.0',
      'aliases' => 
      array (
      ),
      'reference' => 'b776d18b303a39f56c63747bcb977ad4b27aca26',
    ),
    'vlucas/phpdotenv' => 
    array (
      'pretty_version' => 'v3.6.7',
      'version' => '3.6.7.0',
      'aliases' => 
      array (
      ),
      'reference' => '2065beda6cbe75e2603686907b2e45f6f3a5ad82',
    ),
    'webbinks/cpe' => 
    array (
      'pretty_version' => 'dev-master',
      'version' => 'dev-master',
      'aliases' => 
      array (
      ),
      'reference' => '9225be79bc908fae64035c6405ecd54c1b125001',
    ),
    'webmozart/assert' => 
    array (
      'pretty_version' => '1.9.1',
      'version' => '1.9.1.0',
      'aliases' => 
      array (
      ),
      'reference' => 'bafc69caeb4d49c39fd0779086c03a3738cbb389',
    ),
    'zendframework/zend-mime' => 
    array (
      'replaced' => 
      array (
        0 => '^2.7.2',
      ),
    ),
    'zendframework/zend-stdlib' => 
    array (
      'replaced' => 
      array (
        0 => '3.2.1',
      ),
    ),
  ),
);







public static function getInstalledPackages()
{
return array_keys(self::$installed['versions']);
}









public static function isInstalled($packageName)
{
return isset(self::$installed['versions'][$packageName]);
}














public static function satisfies(VersionParser $parser, $packageName, $constraint)
{
$constraint = $parser->parseConstraints($constraint);
$provided = $parser->parseConstraints(self::getVersionRanges($packageName));

return $provided->matches($constraint);
}










public static function getVersionRanges($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

$ranges = array();
if (isset(self::$installed['versions'][$packageName]['pretty_version'])) {
$ranges[] = self::$installed['versions'][$packageName]['pretty_version'];
}
if (array_key_exists('aliases', self::$installed['versions'][$packageName])) {
$ranges = array_merge($ranges, self::$installed['versions'][$packageName]['aliases']);
}
if (array_key_exists('replaced', self::$installed['versions'][$packageName])) {
$ranges = array_merge($ranges, self::$installed['versions'][$packageName]['replaced']);
}
if (array_key_exists('provided', self::$installed['versions'][$packageName])) {
$ranges = array_merge($ranges, self::$installed['versions'][$packageName]['provided']);
}

return implode(' || ', $ranges);
}





public static function getVersion($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

if (!isset(self::$installed['versions'][$packageName]['version'])) {
return null;
}

return self::$installed['versions'][$packageName]['version'];
}





public static function getPrettyVersion($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

if (!isset(self::$installed['versions'][$packageName]['pretty_version'])) {
return null;
}

return self::$installed['versions'][$packageName]['pretty_version'];
}





public static function getReference($packageName)
{
if (!isset(self::$installed['versions'][$packageName])) {
throw new \OutOfBoundsException('Package "' . $packageName . '" is not installed');
}

if (!isset(self::$installed['versions'][$packageName]['reference'])) {
return null;
}

return self::$installed['versions'][$packageName]['reference'];
}





public static function getRootPackage()
{
return self::$installed['root'];
}







public static function getRawData()
{
return self::$installed;
}



















public static function reload($data)
{
self::$installed = $data;
}
}
