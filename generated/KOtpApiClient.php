<?php

namespace KOtp\Sdk\Generated;

use KOtp\Sdk\Generated\Balance\BalanceRequestBuilder;
use KOtp\Sdk\Generated\CreditLedger\CreditLedgerRequestBuilder;
use KOtp\Sdk\Generated\Issue\IssueRequestBuilder;
use KOtp\Sdk\Generated\Issues\IssuesRequestBuilder;
use KOtp\Sdk\Generated\Status\StatusRequestBuilder;
use KOtp\Sdk\Generated\Templates\TemplatesRequestBuilder;
use KOtp\Sdk\Generated\Verify\VerifyRequestBuilder;
use Microsoft\Kiota\Abstractions\ApiClientBuilder;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Serialization\Form\FormParseNodeFactory;
use Microsoft\Kiota\Serialization\Form\FormSerializationWriterFactory;
use Microsoft\Kiota\Serialization\Json\JsonParseNodeFactory;
use Microsoft\Kiota\Serialization\Json\JsonSerializationWriterFactory;
use Microsoft\Kiota\Serialization\Multipart\MultipartSerializationWriterFactory;
use Microsoft\Kiota\Serialization\Text\TextParseNodeFactory;
use Microsoft\Kiota\Serialization\Text\TextSerializationWriterFactory;

/**
 * The main entry point of the SDK, exposes the configuration and the fluent API.
*/
class KOtpApiClient extends BaseRequestBuilder 
{
    /**
     * The balance property
    */
    public function balance(): BalanceRequestBuilder {
        return new BalanceRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The creditLedger property
    */
    public function creditLedger(): CreditLedgerRequestBuilder {
        return new CreditLedgerRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The issue property
    */
    public function issue(): IssueRequestBuilder {
        return new IssueRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The issues property
    */
    public function issues(): IssuesRequestBuilder {
        return new IssuesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The status property
    */
    public function status(): StatusRequestBuilder {
        return new StatusRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The templates property
    */
    public function templates(): TemplatesRequestBuilder {
        return new TemplatesRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * The verify property
    */
    public function verify(): VerifyRequestBuilder {
        return new VerifyRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Instantiates a new KOtpApiClient and sets the default values.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct(RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}');
        ApiClientBuilder::registerDefaultSerializer(JsonSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultSerializer(TextSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultSerializer(FormSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultSerializer(MultipartSerializationWriterFactory::class);
        ApiClientBuilder::registerDefaultDeserializer(JsonParseNodeFactory::class);
        ApiClientBuilder::registerDefaultDeserializer(TextParseNodeFactory::class);
        ApiClientBuilder::registerDefaultDeserializer(FormParseNodeFactory::class);
        if (empty($this->requestAdapter->getBaseUrl())) {
            $this->requestAdapter->setBaseUrl('https://api.k-otp.dev/v1');
        }
        $this->pathParameters['baseurl'] = $this->requestAdapter->getBaseUrl();
    }

}
