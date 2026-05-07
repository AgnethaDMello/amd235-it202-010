<?php

/**
 * This file is a wrapper for our API calls.
 * Here, each endpoint needed will be exposes as a function.
 * The function will take the parameters needed for the API call and return the result.
 * The function will also handle the API key and endpoint.
 * Requires the api_helper.php file and load_api_keys.php file.
 */

function fetch_airport($name)
{
    $data = ["name" => $name];
    $endpoint = "https://airports.p.rapidapi.com/v1/airports";
    $isRapidAPI = true;
    $rapidAPIHost = "airports.p.rapidapi.com";
    $result = post($endpoint, "AIRPORT_API_KEY", $data, $isRapidAPI, $rapidAPIHost);
    //example of cached data to save the quotas, don't forget to comment out the get() if using the cached data for testing
    // $result = ["status" => 200, "response" => '[{"icao":"HTSD","iata":"","name":"Singida Airport","city":"Singida","state":"Singida","country":"TZ","country_name":"Tanzania, United Republic of","elevation":5000,"lat":-4.8169999123,"lon":34.733001709,"tz":"Africa/Dar_es_Salaam","ac":"","an":"Singida Airport","cn":"Tanzania, United Republic of","cc":"TZ","ct":"Singida"},{"icao":"YSGT","iata":"SIX","name":"Singleton Airport","city":"Singleton","state":"New-South-Wales","country":"AU","country_name":"Australia","elevation":46,"lat":-32.600832,"lon":151.193056,"tz":"Australia/Sydney","ac":"SIX","an":"Singleton Airport","cn":"Australia","cc":"AU","ct":"Singleton"},{"icao":"WSSS","iata":"SIN","name":"Singapore Changi International Airport","city":"Singapore","state":"North-East","country":"SG","country_name":"Singapore","elevation":22,"lat":1.3501900434,"lon":103.9940032959,"tz":"Asia/Singapore","ac":"SIN","an":"Singapore Changi International Airport","cn":"Singapore","cc":"SG","ct":"Singapore"},{"icao":"SING","iata":"","name":"Fazenda Sao Joao Airport","city":"Nova Granada","state":"Sao-Paulo","country":"BR","country_name":"Brazil","elevation":1739,"lat":-20.5566673279,"lon":-49.2883338928,"tz":"America/Sao_Paulo","ac":"","an":"Fazenda Sao Joao Airport","cn":"Brazil","cc":"BR","ct":"Nova Granada"},{"icao":"WSAC","iata":"","name":"Changi Air Base","city":"Singapore","state":"","country":"SG","country_name":"Singapore","elevation":22,"lat":1.3441400528,"lon":104.009002686,"tz":"Asia/Singapore","ac":"","an":"Changi Air Base","cn":"Singapore","cc":"SG","ct":"Singapore"},{"icao":"68CO","iata":"","name":"Singleton Ranch Airport","city":"Byers","state":"Colorado","country":"US","country_name":"United States of America","elevation":4940,"lat":39.8722000122,"lon":-104.1529998779,"tz":"America/Denver","ac":"","an":"Singleton Ranch Airport","cn":"United States of America","cc":"US","ct":"Byers"},{"icao":"WIOI","iata":"","name":"Singkawang Airport","city":"Sinkawang-Borneo Island","state":"","country":"ID","country_name":"Indonesia","elevation":276,"lat":1.0756800175,"lon":109.68800354,"tz":"Asia/Pontianak","ac":"","an":"Singkawang Airport","cn":"Indonesia","cc":"ID","ct":"Sinkawang-Borneo Island"},{"icao":"97VA","iata":"","name":"Singleton Airport","city":"Warm Springs","state":"Virginia","country":"US","country_name":"United States of America","elevation":2060,"lat":38.2107009888,"lon":-79.7134017944,"tz":"America/New_York","ac":"","an":"Singleton Airport","cn":"United States of America","cc":"US","ct":"Warm Springs"},{"icao":"YDOC","iata":"","name":"Dochra Airfield","city":"Singleton","state":"New-South-Wales","country":"AU","country_name":"Australia","elevation":185,"lat":-32.6500015259,"lon":151.207992554,"tz":"Australia/Sydney","ac":"","an":"Dochra Airfield","cn":"Australia","cc":"AU","ct":"Singleton"},{"icao":"IN87","iata":"","name":"Singletons Landing Strip","city":"Knox","state":"Indiana","country":"US","country_name":"United States of America","elevation":685,"lat":41.351398468,"lon":-86.6264038086,"tz":"America/Indiana/Knox","ac":"","an":"Singletons Landing Strip","cn":"United States of America","cc":"US","ct":"Knox"}]'];
    error_log("API Response: " . var_export($result, true));
    if (se($result, "status", 400, false) == 200 && isset($result["response"])) {
        $result = json_decode($result["response"], true);
    } else {
        $result = [];
    }
    $transformedResult = [];
    // transform data to match our DB structure
    if (isset($result["World Airports"])) {
        
        $airport = $result["World Airports"];
        foreach ($airport as $k => $v) {
            // remove the numbers from the keys and fix spaces to underscores
            // "01. symbol"
            //["01.", "symbol"]
            $k = str_replace(" ", "_", /*symbol*/ explode(" ", $k, 2)[1]);

            $v = str_replace("%", "", $v);
            if (is_numeric($v)) {
                if(strpos($v, ".") !== false) {
                    $v = floatval($v);
                } else {
                    $v = intval($v);
                }
            }
            // assign updated/mapped key/values
            $transformedResult[$k] = $v;
        }
        // removed used data
        unset($transformedResult["previous_close"]);
        unset($transformedResult["change"]);
    }
    return $transformedResult;
}
function search_airports($search){
    $data = ["search" => $search];
    $endpoint = "https://airports.p.rapidapi.com/v1/airports";
    $isRapidAPI = true;
    $rapidAPIHost = "airports.p.rapidapi.com";
    $result = post($endpoint, "AIRPORT_API_KEY", $data, $isRapidAPI, $rapidAPIHost);
    //example of cached data to save the quotas, don't forget to comment out the get() if using the cached data for testing
    // $result = ["status" => 200, "response" => '[{"icao":"HTSD","iata":"","name":"Singida Airport","city":"Singida","state":"Singida","country":"TZ","country_name":"Tanzania, United Republic of","elevation":5000,"lat":-4.8169999123,"lon":34.733001709,"tz":"Africa/Dar_es_Salaam","ac":"","an":"Singida Airport","cn":"Tanzania, United Republic of","cc":"TZ","ct":"Singida"},{"icao":"YSGT","iata":"SIX","name":"Singleton Airport","city":"Singleton","state":"New-South-Wales","country":"AU","country_name":"Australia","elevation":46,"lat":-32.600832,"lon":151.193056,"tz":"Australia/Sydney","ac":"SIX","an":"Singleton Airport","cn":"Australia","cc":"AU","ct":"Singleton"},{"icao":"WSSS","iata":"SIN","name":"Singapore Changi International Airport","city":"Singapore","state":"North-East","country":"SG","country_name":"Singapore","elevation":22,"lat":1.3501900434,"lon":103.9940032959,"tz":"Asia/Singapore","ac":"SIN","an":"Singapore Changi International Airport","cn":"Singapore","cc":"SG","ct":"Singapore"},{"icao":"SING","iata":"","name":"Fazenda Sao Joao Airport","city":"Nova Granada","state":"Sao-Paulo","country":"BR","country_name":"Brazil","elevation":1739,"lat":-20.5566673279,"lon":-49.2883338928,"tz":"America/Sao_Paulo","ac":"","an":"Fazenda Sao Joao Airport","cn":"Brazil","cc":"BR","ct":"Nova Granada"},{"icao":"WSAC","iata":"","name":"Changi Air Base","city":"Singapore","state":"","country":"SG","country_name":"Singapore","elevation":22,"lat":1.3441400528,"lon":104.009002686,"tz":"Asia/Singapore","ac":"","an":"Changi Air Base","cn":"Singapore","cc":"SG","ct":"Singapore"},{"icao":"68CO","iata":"","name":"Singleton Ranch Airport","city":"Byers","state":"Colorado","country":"US","country_name":"United States of America","elevation":4940,"lat":39.8722000122,"lon":-104.1529998779,"tz":"America/Denver","ac":"","an":"Singleton Ranch Airport","cn":"United States of America","cc":"US","ct":"Byers"},{"icao":"WIOI","iata":"","name":"Singkawang Airport","city":"Sinkawang-Borneo Island","state":"","country":"ID","country_name":"Indonesia","elevation":276,"lat":1.0756800175,"lon":109.68800354,"tz":"Asia/Pontianak","ac":"","an":"Singkawang Airport","cn":"Indonesia","cc":"ID","ct":"Sinkawang-Borneo Island"},{"icao":"97VA","iata":"","name":"Singleton Airport","city":"Warm Springs","state":"Virginia","country":"US","country_name":"United States of America","elevation":2060,"lat":38.2107009888,"lon":-79.7134017944,"tz":"America/New_York","ac":"","an":"Singleton Airport","cn":"United States of America","cc":"US","ct":"Warm Springs"},{"icao":"YDOC","iata":"","name":"Dochra Airfield","city":"Singleton","state":"New-South-Wales","country":"AU","country_name":"Australia","elevation":185,"lat":-32.6500015259,"lon":151.207992554,"tz":"Australia/Sydney","ac":"","an":"Dochra Airfield","cn":"Australia","cc":"AU","ct":"Singleton"},{"icao":"IN87","iata":"","name":"Singletons Landing Strip","city":"Knox","state":"Indiana","country":"US","country_name":"United States of America","elevation":685,"lat":41.351398468,"lon":-86.6264038086,"tz":"America/Indiana/Knox","ac":"","an":"Singletons Landing Strip","cn":"United States of America","cc":"US","ct":"Knox"}]'];
    error_log("API Response: " . var_export($result, true));
    if (se($result, "status", 400, false) == 200 && isset($result["response"])) {
        $result = json_decode($result["response"], true);
        if (isset($result["message"])) {
            error_log("API Error: " . $result["message"]);
            flash("Airport API quota exceeded. Try again later or upgrade plan.", "danger");
            return [];
        }
    } else {
        $result = [];
    }
    // transform data
    if(isset($result["bestMatches"])){
        $result = $result["bestMatches"];
        $transformedResult = [];
        foreach($result as $r){
            
            // fixed keys
            foreach($r as $k=>$v){
                // "1. symbol"
                // ["1.", "symbol"]
                // "symbol"
                $nk = str_replace(" ", "_", explode(" ", $k, 2)[1]);
                $r[$nk] = $v;
                unset($r[$k]);
            }
            if(strlen($r["symbol"]) > 6){
                continue;
            }
            // map/extract desired information
            $data = [
                "api_id" => null,
                "icao" => $r["icao"] ?? null,
                "iata" => $r["iata"] ?? null,
                "airport_name" => $r["name"] ?? ($r["an"] ?? null),
                "city" => $r["city"] ?? null,
                "state_region" => $r["state"] ?? ($r["ct"] ?? null),
                "country_code" => $r["cc"] ?? ($r["country"] ?? null),
                "country_name" => $r["cn"] ?? null,
                "latitude" => $r["lat"] ?? null,
                "longitude" => $r["lon"] ?? null,
                "timezone" => $r["tz"] ?? null,
                "is_api" => 1
            ];
            array_push($transformedResult, $data);
        }
    }
    return $transformedResult;
}