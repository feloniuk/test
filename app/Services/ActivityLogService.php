<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use App\Services\UserAgentParserService;
use Cache;

class ActivityLogService
{
    protected $request = null;

    /**
     * Log Name
     * @var string|null $logName
     */
    protected $logName = null;

    /**
     * Log Description
     * @var string $description
     */
    protected $description = 'Not Provided';

    /**
     * Causer Model
     * @var Model|null $causerModel
     */
    protected $causerModel = null;

    /**
     * Subject Model
     * @var Model|null $subjectModel
     */
    protected $subjectModel = null;

    /**
     * Properties data to store in the log
     * @param array|null $properties
     */
    protected $properties = null;

    /**
     * Define constructor
     */
    public function __construct()
    {
        $this->request = Request::instance();
    }

    /**
     * Log login activities
     * @param string $status
     * @param string $message
     * @return void
     */
    public function userLogin(string $status = null, string $message = null)
    {
        $causerTypeArray = ['Incorrect', 'Deleted', 'Pending', 'Inactive'];
        $this->logName = 'USER LOGIN';
        $this->properties['status'] = $status;
        $this->setRequestProperties();

        if (in_array($message, $causerTypeArray)) {
            $this->causerModel = User::where('email', $this->request->email)->first();
            $this->description = $message . " | user: {$this->request->email}";
        } else {
            $this->description = $message  . " | user: {$this->request->email}";
        }

        $this->storeActivity();
    }

    /**
     * Log logout activities
     * @param string $status
     * @param string $message
     * @param User $causerModel
     * @return void
     */
    public function userLogout(string $status = null, string $message = null, User $causerModel)
    {
        $this->logName = 'USER LOGOUT';
        $this->properties['status'] = $status;
        $this->setRequestProperties();
        $this->description = $message  . " | user: {$causerModel->email}";
        $this->causerModel = $causerModel;

        $this->storeActivity();
    }

    public function userVisitProduct(Product $product)
    {
        $this->logName = 'PRODUCT VISIT';
        $this->setRequestProperties();

        $cacheKey = 'product_visited_' . $product->slug . '_' . Request::ip();

        if (!Cache::has($cacheKey)) {
            if (auth()->check()) {
                $user = auth()->user();
                $this->causerModel = $user;
                $this->description = "User: {$user->email} visited product: {$product->slug}";
            } else {
                $this->description = "Guest visited product: {$product->slug}";
            }
            $this->subjectModel = $product;
            $this->storeActivity();

            Cache::put($cacheKey, true, now()->addMinutes(30));
        }
    }

    public function userViewProduct(Product $product)
    {
        $this->logName = 'PRODUCT VIEWED';
        $this->setRequestProperties();

        $cacheKey = 'product_viewed_' . $product->slug . '_' . Request::ip();

        if (!Cache::has($cacheKey)) {
            if (auth()->check()) {
                $user = auth()->user();
                $this->causerModel = $user;
                $this->description = "User: {$user->email} viewed product: {$product->slug}";
            } else {
                $this->description = "Guest viewed product: {$product->slug}";
            }
            $this->subjectModel = $product;
            $this->storeActivity();

            Cache::put($cacheKey, true, now()->addMinutes(30));
        }
    }

    /**
     * Set url, method, ip address and user agent as properties
     * @return void
     */
    public function setRequestProperties()
    {
        $this->properties['url'] = Request::fullUrl();
        $this->properties['method'] = Request::method();
        $this->properties['ip_address'] = Request::ip();
        $this->properties['user_agent'] = Request::header('user-agent');
        $this->properties['referer'] = Request::header('referer');

        // Определение источника перехода
        if (!empty($this->properties['referer'])) {
            $refererHost = parse_url($this->properties['referer'], PHP_URL_HOST);

            if ($refererHost) {
                // Пример определения поисковых систем
                if (strpos($refererHost, 'google.') !== false) {
                    $this->properties['source'] = 'Google';
                } elseif (strpos($refererHost, 'facebook.') !== false) {
                    $this->properties['source'] = 'Facebook';
                } elseif (strpos($refererHost, 'instagram.') !== false) {
                    $this->properties['source'] = 'Instagram';
                } elseif (strpos($refererHost, 'tiktok.') !== false) {
                    $this->properties['source'] = 'TikTok';
                }
            }
        }

        $UAP = new UserAgentParserService();
        $parsedUA = $UAP->parse($this->properties['user_agent']);

        $this->properties['browser'] = $parsedUA['browser'];
        $this->properties['browser_version'] = $parsedUA['version'];
        $this->properties['platform'] = $parsedUA['platform'];
    }

    /**
     * Store activity using package helper function
     * @return void
     */
    public function storeActivity()
    {
        $activity = activity($this->logName);

        if ($this->properties != null) {
            $activity->withProperties($this->properties);
        }
        if ($this->causerModel != null) {
            $activity->causedBy($this->causerModel);
        }
        if ($this->subjectModel != null) {
            $activity->performedOn($this->subjectModel);
        }

        $activity->log($this->description);                 //finally saves the activity
    }
}
