<?php

namespace Plivo\Tests\Resources;




use Plivo\Http\PlivoRequest;
use Plivo\Http\PlivoResponse;
use Plivo\Tests\BaseTestCase;


/**
 * Class MessageTest
 * @package Plivo\Tests\Resources
 */
class BrandTest extends BaseTestCase {

    public function testBrandCreate()
    {
        $request = new PlivoRequest(
            'POST',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/',
            [
                'brand_alias' => "vishnu128",
                'profile_uuid' => "3cf3e991-2f94-4910-9712-61442987a2d0",
                'brand_type' => "starter",
                'secondary_vetting' => false
            ]);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandCreationResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->create("vishnu128", "3cf3e991-2f94-4910-9712-61442987a2d0","starter", false);

        self::assertNotNull($actual);
    }

    public function testGetBrand()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'GET',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/',
            []);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandGetResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->get($brandID);
        self::assertNotNull($actual);
        $this->assertRequest($request);

    }
   
    
    function testBrandList()
    {
        $request = new PlivoRequest(
            'Get',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/',
            []);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandListResponse.json');
        
        $this->mock(new PlivoResponse($request,202, $body));
        
        $actual = $this->client->brand->list();
        
        $this->assertRequest($request);
        
        self::assertNotNull($actual);
    }

    public function testGetBrandUsecase()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'GET',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/usecases' . '/',
            []);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandGetUsecasesResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->get_brand_usecases($brandID);
        self::assertNotNull($actual);
        $this->assertRequest($request);

    }

    public function testDeleteBrandUsecase()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'DELETE',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/',
            []);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandDeleteResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->delete($brandID);
        self::assertNotNull($actual);
        $this->assertRequest($request);

    }

    public function testTriggerAuthplus()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'POST',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/authplus/',
            ['business_contact_email' => 'jane.doe@example.com']);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandTriggerAuthplusResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->trigger_authplus(
            $brandID, ['business_contact_email' => 'jane.doe@example.com']);

        $this->assertRequest($request);
        self::assertEquals('INITIATED', $actual['authplus_status']);
    }

    public function testTriggerAuthplusWithProfileEmail()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'POST',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/authplus/',
            []);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandTriggerAuthplusResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $this->client->brand->trigger_authplus($brandID);

        $this->assertRequest($request);
    }

    public function testTriggerAuthplusRefused()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'POST',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/authplus/',
            []);
        $body = json_encode([
            'api_id' => 'e1474046-0723-11ed-ab02-0242ac110004',
            'error' => 'Auth+ is already completed for this brand.']);

        $this->mock(new PlivoResponse($request,409, $body));

        $actual = $this->client->brand->trigger_authplus($brandID);

        $this->assertRequest($request);
        self::assertEquals('Auth+ is already completed for this brand.', $actual['error']);
    }

    public function testResendAuthplus()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'POST',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/authplus/resend/',
            []);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandResendAuthplusResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->resend_authplus($brandID);

        $this->assertRequest($request);
        self::assertEquals('Verification email sent.', $actual['message']);
    }

    public function testGetBrandAuthplusFields()
    {
        $brandID = "BRPXS6E";
        $request = new PlivoRequest(
            'GET',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/'.$brandID.'/',
            []);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandGetResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->get($brandID);

        self::assertEquals('COMPLETED', $actual->brand['authplus_status']);
        self::assertEquals('jane.doe@example.com', $actual->brand['business_contact_email']);
    }

    public function testBrandListFilterByAuthplusStatus()
    {
        $request = new PlivoRequest(
            'GET',
            'Account/MAXXXXXXXXXXXXXXXXXX/10dlc/Brand/',
            ['authplus_status' => 'REQUIRED,FAILED']);
        $body = file_get_contents(__DIR__ . '/../Mocks/brandListResponse.json');

        $this->mock(new PlivoResponse($request,200, $body));

        $actual = $this->client->brand->list(['authplus_status' => 'REQUIRED,FAILED']);

        $this->assertRequest($request);
        self::assertEquals('REQUIRED', $actual['brands'][0]['authplus_status']);
        self::assertEquals('jane.doe@example.com', $actual['brands'][0]['business_contact_email']);
        self::assertArrayNotHasKey('authplus_status', $actual['brands'][1]);
    }

}