<?php

namespace Sunnysideup\FlushFrontEnd\Model;

use Override;
use SilverStripe\Control\Controller;
use SilverStripe\Control\Director;
use SilverStripe\Core\Environment;
use SilverStripe\Core\Flushable;
use SilverStripe\Forms\CheckboxField;
use SilverStripe\Forms\ReadonlyField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\DB;
use SilverStripe\Security\Security;
use Sunnysideup\FlushFrontEnd\Control\FlushReceiver;

/**
 * Class \Sunnysideup\FlushFrontEnd\Model\FlushRecord
 *
 * @property ?string $Code
 * @property ?string $Response
 * @property bool $Done
 * @mixin AssetControlExtension
 * @mixin DataObjectExtension
 * @mixin FileLinkTracking
 * @mixin FixBooleanSearchAsExtension
 * @mixin RecursivePublishable
 * @mixin SiteTreeLinkTracking
 * @mixin VersionedStateExtension
 */
class FlushRecord extends DataObject implements Flushable
{
    protected static $done = false;

    private static $table_name = 'FlushRecord';

    private static $db = [
        'Code' => 'Varchar',
        'Response' => 'Text',
        'Done' => 'Boolean',
    ];

    private static $summary_fields = [
        'Created.Nice' => 'When',
        'Code' => 'Code',
        'Done.Nice' => 'Done',
    ];

    private static $indexes = [
        'ID' => true,
        'Done' => true,
        'Code' => true,
    ];

    private static $default_sort = [
        'ID' => 'DESC',
    ];

    #[Override]
    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $fields->addFieldsToTab(
            'Root.Main',
            [
                ReadonlyField::create(
                    'Created',
                    'When'
                ),
                ReadonlyField::create(
                    'Code',
                    'Code'
                ),
                ReadonlyField::create(
                    'Response',
                    'Response'
                ),
                CheckboxField::create(
                    'Done',
                    'Done'
                ),
            ]
        );

        return $fields;
    }

    public static function flush()
    {
        if (Security::database_is_ready() && Director::is_cli() && false === self::$done) {
            self::$done = true;
            register_shutdown_function(function () {
                $obj = FlushRecord::create();
                $obj->write();
                sleep(2);
                $code = $obj->Code;
                $url = Director::absoluteURL(
                    Controller::join_links(FlushReceiver::my_url_segment(), 'do', $code)
                );
                // the credentials are sent as an Authorization header, never as part of the url (that gets printed / logged).
                $userPwd = '';
                if (! Director::isLive()) {
                    $user = Environment::getEnv('SS_BASIC_AUTH_USER') ?: Environment::getEnv('SS_BASIC_AUTH_USERNAME') ?: Environment::getEnv('SS_DEFAULT_ADMIN_USERNAME') ?: Environment::getEnv('SS_DEFAULT_ADMIN_USERNAME');
                    $pass = Environment::getEnv('SS_BASIC_AUTH_PASSWORD');
                    if ($user && $pass) {
                        $userPwd = $user . ':' . $pass;
                    }
                }

                DB::alteration_message('Creating flush link: ' . $url);
                // Create a new cURL resource
                $ch = curl_init();
                if ($userPwd !== '') {
                    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                    curl_setopt($ch, CURLOPT_USERPWD, $userPwd);
                }
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
                curl_setopt($ch, CURLOPT_TIMEOUT, 300);

                // Set the file URL to fetch through cURL
                curl_setopt($ch, CURLOPT_URL, $url);

                // Do not check the SSL certificates
                if (Director::isDev()) {
                    // nosemgrep: php.lang.security.curl-ssl-verifypeer-off.curl-ssl-verifypeer-off
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                }

                // Return the actual result of the curl result instead of success code
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HEADER, 0);
                $data = curl_exec($ch);
                curl_close($ch);

                $obj->Response = $data;
                $obj->write();
                echo $data;
            });
        }
    }

    public static function run_flush($url)
    {
    }

    #[Override]
    protected function onBeforeWrite()
    {
        parent::onBeforeWrite();
        $hex = bin2hex(random_bytes(18));
        $code = serialize($hex);
        $code = preg_replace('#[^a-zA-Z0-9]+#', '', $code);

        $this->Code = $code;
    }
}
