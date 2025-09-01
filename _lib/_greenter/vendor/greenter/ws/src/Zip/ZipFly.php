<?php
/**
 * Created by PhpStorm.
 * User: Giansalex
 * Date: 16/07/2017
 * Time: 13:00.
 */

namespace Greenter\Zip;

/**
 * Class ZipFile.
 */
class ZipFly /* implements CompressInterface, DecompressInterface*/
{


    /**
     * Comprime el contenido del archivo con el nombre especifico y retorna el contenido del zip.
     *
     * @param string $filename
     * @param string $content
     *
     * @return string
     */
    public function compress($filename, $content)
    {

        $zipFile = new \PhpZip\ZipFile();

        $zipFile->addFromString($filename, $content);

        return $zipFile->outputAsString();

    }

    /**
     * Extract files.
     *
     * @param string        $content
     * @param callable|null $filter
     *
     * @return array
     */
    public function decompress($content, callable $filter = null)
    {

      $zipFile = new \PhpZip\ZipFile();

      // /$zipFile->openFromString($content);
      if(!is_string($content))
      {
        return false;
      }
      $zipFile->openFromString($content);

      $listFiles = $zipFile->getListFiles();

      foreach($listFiles as $key=>$name)
      {
        if (!$filter || $filter($name)) {
          $fileToExtract = $name;
          break;
        }

      }

      $output = $zipFile->getEntryContents($fileToExtract);

      return $output;

    }

    public function decompressXmlFile($zipContent)
    {

      $zipFile = new \PhpZip\ZipFile();

      if(!is_string($zipContent))
      {
        return false;
      }

      $zipFile->openFromString($zipContent);

      $listFiles = $zipFile->getListFiles();

      foreach($listFiles as $key=>$name)
      {
        if(end(explode('.',strtolower($name)))=='xml')
        {
          $fileToExtract = $name;
          break;
        }
      }

      $output = $zipFile->getEntryContents($fileToExtract);

      return $output;

    }

    private function getFileExtension($filename)
    {
        $lastDotPos = strrpos($filename, '.');
        if (!$lastDotPos) {
            return '';
        }

        return substr($filename, $lastDotPos + 1);
    }
}
