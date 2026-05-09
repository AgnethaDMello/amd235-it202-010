<?php
require(__DIR__ . "/../../partials/nav.php");

$result = [];
if (isset($_GET["name"])) {
    $data = ["search" => $_GET["name"]];
    $endpoint = "https://airports.p.rapidapi.com/v1/airports";
    $isRapidAPI = true;
    $rapidAPIHost = "airports.p.rapidapi.com";
    $result = post($endpoint, "AIRPORT_API_KEY", $data, $isRapidAPI, $rapidAPIHost);
    //example of cached data to save the quotas, don't forget to comment out the get() if using the cached data for testing
    //$result = ["status" => 200, "response" => '[{"icao":"HTSD","iata":"","name":"Singida Airport","city":"Singida","state":"Singida","country":"TZ","country_name":"Tanzania, United Republic of","elevation":5000,"lat":-4.8169999123,"lon":34.733001709,"tz":"Africa/Dar_es_Salaam","ac":"","an":"Singida Airport","cn":"Tanzania, United Republic of","cc":"TZ","ct":"Singida"},{"icao":"YSGT","iata":"SIX","name":"Singleton Airport","city":"Singleton","state":"New-South-Wales","country":"AU","country_name":"Australia","elevation":46,"lat":-32.600832,"lon":151.193056,"tz":"Australia/Sydney","ac":"SIX","an":"Singleton Airport","cn":"Australia","cc":"AU","ct":"Singleton"},{"icao":"WSSS","iata":"SIN","name":"Singapore Changi International Airport","city":"Singapore","state":"North-East","country":"SG","country_name":"Singapore","elevation":22,"lat":1.3501900434,"lon":103.9940032959,"tz":"Asia/Singapore","ac":"SIN","an":"Singapore Changi International Airport","cn":"Singapore","cc":"SG","ct":"Singapore"},{"icao":"SING","iata":"","name":"Fazenda Sao Joao Airport","city":"Nova Granada","state":"Sao-Paulo","country":"BR","country_name":"Brazil","elevation":1739,"lat":-20.5566673279,"lon":-49.2883338928,"tz":"America/Sao_Paulo","ac":"","an":"Fazenda Sao Joao Airport","cn":"Brazil","cc":"BR","ct":"Nova Granada"},{"icao":"WSAC","iata":"","name":"Changi Air Base","city":"Singapore","state":"","country":"SG","country_name":"Singapore","elevation":22,"lat":1.3441400528,"lon":104.009002686,"tz":"Asia/Singapore","ac":"","an":"Changi Air Base","cn":"Singapore","cc":"SG","ct":"Singapore"},{"icao":"68CO","iata":"","name":"Singleton Ranch Airport","city":"Byers","state":"Colorado","country":"US","country_name":"United States of America","elevation":4940,"lat":39.8722000122,"lon":-104.1529998779,"tz":"America/Denver","ac":"","an":"Singleton Ranch Airport","cn":"United States of America","cc":"US","ct":"Byers"},{"icao":"WIOI","iata":"","name":"Singkawang Airport","city":"Sinkawang-Borneo Island","state":"","country":"ID","country_name":"Indonesia","elevation":276,"lat":1.0756800175,"lon":109.68800354,"tz":"Asia/Pontianak","ac":"","an":"Singkawang Airport","cn":"Indonesia","cc":"ID","ct":"Sinkawang-Borneo Island"},{"icao":"97VA","iata":"","name":"Singleton Airport","city":"Warm Springs","state":"Virginia","country":"US","country_name":"United States of America","elevation":2060,"lat":38.2107009888,"lon":-79.7134017944,"tz":"America/New_York","ac":"","an":"Singleton Airport","cn":"United States of America","cc":"US","ct":"Warm Springs"},{"icao":"YDOC","iata":"","name":"Dochra Airfield","city":"Singleton","state":"New-South-Wales","country":"AU","country_name":"Australia","elevation":185,"lat":-32.6500015259,"lon":151.207992554,"tz":"Australia/Sydney","ac":"","an":"Dochra Airfield","cn":"Australia","cc":"AU","ct":"Singleton"},{"icao":"IN87","iata":"","name":"Singletons Landing Strip","city":"Knox","state":"Indiana","country":"US","country_name":"United States of America","elevation":685,"lat":41.351398468,"lon":-86.6264038086,"tz":"America/Indiana/Knox","ac":"","an":"Singletons Landing Strip","cn":"United States of America","cc":"US","ct":"Knox"}]'];
    error_log("Response: " . var_export($result, true));
    if (se($result, "status", 400, false) == 200 && isset($result["response"])) {
        $result = json_decode($result["response"], true);
    } else {
        $result = [];
    }
}
?>
<div class="container-fluid">
    <h1>World Airports Info</h1>
    <p>Remember, we typically won't be frequently calling live data from our API, this is merely a quick sample. We'll want to cache data in our DB to save on API quota.</p>
    <form>
        <div>
            <label>Airport Name</label>
            <input name="name" />
            <input type="submit" value="Fetch Airport" />
        </div>
    </form>
    <div class="row ">
        <?php if (isset($result)) : ?>
            <?php foreach ($result as $airport) : ?>
                <pre>
                    <?php var_export($airport);?>
                </pre>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php
require(__DIR__ . "/../../partials/flash.php");