<?php
	include "../../conn.php";
			
	header('Content-Type: application/json; charset=utf-8');
	header('Strict-Transport-Security: max-age=31536000');
	header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization');
	header('Access-Control-Allow-Credentials: true');
	$origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
	header('Access-Control-Allow-Origin: ' . $origin);
	header('vary: Origin');
	
	date_default_timezone_set("Asia/Kolkata");
	$shnunc = date("Y-m-d H:i:s");
	$res = [
		'code' => 11,
		'msg' => 'Method not allowed',
		'msgCode' => 12,
		'serviceNowTime' => $shnunc,
	];
	$shonubody = file_get_contents("php://input");
	$shonupost = json_decode($shonubody, true);
	if ($_SERVER['REQUEST_METHOD'] != 'GET') {		
		if (isset($shonupost['language']) && isset($shonupost['random']) && isset($shonupost['signature']) && isset($shonupost['timestamp'])) {
			$language = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['language']));
			$random = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['random']));
			$signature = htmlspecialchars(mysqli_real_escape_string($conn, $shonupost['signature']));
			$shonustr = '{"language":'.$language.',"random":"'.$random.'"}';
			$shonusign = strtoupper(md5($shonustr));
			if($shonusign == $signature){				
// $data['popular']['platformList'] = [
//      [
//         'vendorId' => '18',
//         'gameCode' => '224',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_224.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '229',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_229.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '232',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_232.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '233',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_233.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '235',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_235.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
    
//     [
//         'vendorId' => '18',
//         'gameCode' => '241',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_241.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ]
// ];
// $data['popular']['clicksTopList'] = [
//   [
//         'vendorId' => '18',
//         'gameCode' => '236',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_236.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '242',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_242.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '254',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_254.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '261',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_261.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '262',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_262.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '297',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_297.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
   
//     [
//         'vendorId' => '18',
//         'gameCode' => '5',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_05.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '6',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_06.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '9',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_09.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '10',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_10.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '13',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_13.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '2',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_02.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '4',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_04.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '14',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_14.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '16',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_16.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '17',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_17.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '21',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_21.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '23',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_23.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '26',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_26.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '27',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_27.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '30',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_30.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '33',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_33.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '35',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_35.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '36',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_36.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '37',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_37.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '38',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_38.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '40',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_40.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '43',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_43.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '44',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_44.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '45',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_45.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '46',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_46.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '47',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_47.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '48',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_48.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '49',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_49.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '51',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_51.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '58',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_58.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '61',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_61.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ],
//     [
//         'vendorId' => '18',
//         'gameCode' => '62',
//         'imgUrl' => 'https://apiprovider.codesellr.com/jiliimg/GAMEID_62.png',
//         'winOdds' => mt_rand(9000, 10000) / 100
//     ]
// ];
$data['popular']['platformList'] = [
    [
        "game_name" => "Royal Fishing",
        "gameCode" => "da61cd767a7a24b0d9f6680be64da5fe",
        "game_type" => "Fish Game",
        "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/km/Game_KMQM_Elite_Aviator_Club_343x200.jpg",
        "vendorId" => "18",
        "winOdds" => mt_rand(9000, 10000) / 100
    ],
    [
        "game_name" => "Bombing Fishing",
        "gameCode" => "cb54272cd536cf77eb6093bae2513095",
        "game_type" => "Fish Game",
        "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jdb/Plinko.png",
        "vendorId" => "18",
        "winOdds" => mt_rand(9000, 10000) / 100
    ],
    [
        "game_name" => "Dinosaur Tycoon",
        "gameCode" => "9ffbc085919e5e19f93a682fd3a737bb",
        "game_type" => "Fish Game",
        "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jdb/Hilo.png",
        "vendorId" => "18",
        "winOdds" => mt_rand(9000, 10000) / 100
    ],
    [
        "game_name" => "Jackpot Fishing",
        "gameCode" => "b1ad7a48e4d4839dbe53fcadf7eb5183",
        "game_type" => "Fish Game",
        "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jdb/Mines2.png",
        "vendorId" => "18",
        "winOdds" => mt_rand(9000, 10000) / 100
    ],
    [
        "game_name" => "Dragon Fortune",
        "gameCode" => "f567f8a94e8cb8162139b7925933cffa",
        "game_type" => "Fish Game",
        "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/km/Game_KMQM_Heist_520x520.jpg",
        "vendorId" => "18",
        "winOdds" => mt_rand(9000, 10000) / 100
    ],
    [
        "game_name" => "Mega Fishing",
        "gameCode" => "b8edd5c876a51eb58c7632aeb00c2fb3",
        "game_type" => "Fish Game",
        "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/km/Game_KMQM_Minesweeper_520x520.jpg",
        "vendorId" => "18",
        "winOdds" => mt_rand(9000, 10000) / 100
    ]
];
$data['popular']['clicksTopList'] = [
     ['vendorId' => '18',"game_name" => "Chicken Road", "gameCode" => "2126c5c458316ba1f2df65b387b60408", "game_type" => "Instant", "imgUrl" => "https://bet444.top/felobet/game-icon/chicken-road.png",'winOdds' => mt_rand(9000, 10000) / 100],
     ['vendorId' => '18',"game_name" => "Chicken Road 2", "gameCode" => "562b299961b0ec40f252a832453c67b0", "game_type" => "Instant", "imgUrl" => "https://bet444.top/felobet/game-icon/chicken-road-2.jpg",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Chin Shi Huang", "gameCode" => "24da72b49b0dd0e5cbef9579d09d8981", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Chin-Shi-Huang.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "God Of Martial", "gameCode" => "21ef8a7ddd39836979170a2e7584e333", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/God-Of-Martial.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Hot Chilli", "gameCode" => "c845960c81d27d7880a636424e53964d", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Hot-Chilli.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Fortune Tree", "gameCode" => "6a7e156ceec5c581cd6b9251854fe504", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Fortune-Tree.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "War Of Dragons", "gameCode" => "4b1d7ffaf9f66e6152ea93a6d0e4215b", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/War-Of-Dragons.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Gem Party", "gameCode" => "756cf3c73a323b4bfec8d14864e3fada", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Gem-Party.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Lucky Ball", "gameCode" => "893669898cd25d9da589a384f1d004df", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Lucky-Ball.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Hyper Burst", "gameCode" => "a47b17970036b37c1347484cf6956920", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Hyper-Burst.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Shanghai Beauty", "gameCode" => "795d0cae623cbf34d7f1aa93bbcded28", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Shanghai-Beauty.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Fa Fa Fa", "gameCode" => "54c41adcf43fdb6d385e38bc09cd77ca", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Fa-Fa-Fa.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Candy Baby", "gameCode" => "2cc3b68cbcfacac2f7ef2fe19abc3c22", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Candy-Baby.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Hawaii Beauty", "gameCode" => "6409b758471b6df30c6b137b49f4d92e", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Hawaii-Beauty.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "SevenSevenSeven", "gameCode" => "61d46add6841aad4758288d68015eca6", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/SevenSevenSeven.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Bubble Beauty", "gameCode" => "a78d2ed972aab8ba06181cc43c54a425", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Bubble-Beauty.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "FortunePig", "gameCode" => "8488c76ee2afb8077fbd7eec62721215", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/FortunePig.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Crazy777", "gameCode" => "8c62471fd4e28c084a61811a3958f7a1", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Crazy777.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Bao boon chin", "gameCode" => "8c4ebb3dc5dcf7b7fe6a26d5aadd2c3d", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Bao-boon-chin.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Night City", "gameCode" => "78e29705f7c6084114f46a0aeeea1372", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Night-City.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Fengshen", "gameCode" => "09699fd0de13edbb6c4a194d7494640b", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Fengshen.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Crazy FaFaFa", "gameCode" => "a57a8d5176b54d4c825bd1eee8ab34df", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Crazy-FaFaFa.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "XiYangYang", "gameCode" => "5a962d0e31e0d4c0798db5f331327e4f", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/XiYangYang.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "DiamondParty", "gameCode" => "48d598e922e8c60643218ccda302af08", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/DiamondParty.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Golden Bank", "gameCode" => "c3f86b78938eab1b7f34159d98796e88", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Golden-Bank.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Dragon Treasure", "gameCode" => "c6955c14f6c28a6c2a0c28274fec7520", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Dragon-Treasure.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Charge Buffalo", "gameCode" => "984615c9385c42b3dad0db4a9ef89070", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Charge-Buffalo.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Lucky Goldbricks", "gameCode" => "d84ef530121953240116e3b2e93f6af4", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Lucky-Goldbricks.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Super Ace", "gameCode" => "bdfb23c974a2517198c5443adeea77a8", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Super-Ace.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Money Coming", "gameCode" => "4bceeb28b1a88c87d1ef518d7af2bba9", "game_type" => "Slot Game", "imgUrl" => "https://bet444.top/felobet/game-images/GAMEID_232.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Golden Queen", "gameCode" => "8de99455c2f23f6827666fd798eb80ef", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Golden-Queen.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Jungle King", "gameCode" => "4db0ec24ff55a685573c888efed47d7f", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Jungle-King.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Monkey Party", "gameCode" => "fd369a4a7486ff303beea267ec5c8eff", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Monkey-Party.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Boxing King", "gameCode" => "981f5f9675002fbeaaf24c4128b938d7", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Boxing-King.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Secret Treasure", "gameCode" => "1d1f267e3a078ade8e5ccd56582ac94f", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Secret-Treasure.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Pharaoh Treasure", "gameCode" => "c7a69ab382bd1ff0e6eb65b90a793bdd", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Pharaoh-Treasure.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Lucky Coming", "gameCode" => "ba858ec8e3b5e2b4da0d16b3a2330ca7", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Lucky-Coming.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Super Rich", "gameCode" => "b92f491a63ac84b106b056e9d46d35c5", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Super-Rich.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "RomaX", "gameCode" => "e5ff8e72418fcc608d72ea21cc65fb70", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/RomaX.png",'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18',"game_name" => "Golden Empire", "gameCode" => "490096198e28f770a3f85adb6ee49e0f", "game_type" => "Slot Game", "imgUrl" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Golden-Empire.png",'winOdds' => mt_rand(9000, 10000) / 100]
];
$data['popular']['clicksVideoTopList'] = [
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Blackjack Silver B',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/9f4xhuhdd005xlbl.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'American Roulette',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/AmericanTable001.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Super Andar Bahar',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/AndarBahar000001.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Bac Bo',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/BacBo00000000001.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Blackjack VIP U',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/bciewncrf5ijneys.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Blackjack VIP X',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/bghflgi59db7d7r2.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Bonsai Speed Baccarat A',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/BonsaiBacc000001.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Bonsai Speed Baccarat B',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/BonsaiBacc000002.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ],
    [
        'vendorId' => '16',
        'gameCode' => '3d3f89247b5ec9e98e76ef2b22da2532',
        'gameNameEn' => 'Bonsai Speed Baccarat C',
        'imgUrl' => 'https://ossimg.bdg123456.com/BDGWin/gamelogo/EVO_Video/BonsaiBacc000003.png',
        'imgUrl2' => '',
        'winOdds' => 0.0
    ]
];
$data['sport'] = [
    [
        "slotsTypeID" => 25,
        'gameCode' => '08ced9dd788aed11ff3c7f387ae0f063',
        "slotsName" => "saba",
        "state" => 1,
        "vendorImg" => "https://bet444.top/felobet/game-icon/api/sports/saba.png"
    ],
    [
        "slotsTypeID" => 14,
        'gameCode' => '92b24e4c25107367a80e0fe1a97c24e4',
        "slotsName" => "Lucky Sports",
        "state" => 1,
        "vendorImg" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/LuckySports/Lucky%20Sports_Logo%2001.jpg"
    ],
    [
        "slotsTypeID" => 25,
        'gameCode' => 'c4b2813f6bbc5abf502ddfb857e604eb',
        "slotsName" => "Wickets9",
        "state" => 1,
        "vendorImg" => "https://bet444.top/felobet/game-icon/api/sports/sports.png"
    ],
   
];

$data['lottery'] = [
    [
        "id" => 1,
        "categoryCode" => "Win Go",
        "categoryName" => "WinGo彩票",
        "state" => 1,
        "sort" => 0,
        "categoryImg" => "https://ossimg.forpicstore777.top/rajalottery/lotterycategory/lotterycategory_202504211530201tr5.png",
        "wingoAmount" => null,
        "k3Amount" => null,
        "fiveDAmount" => null,
        "trxWingoAmount" => null
    ],
    [
        "id" => 2,
        "categoryCode" => "K3",
        "categoryName" => "K3彩票",
        "state" => 1,
        "sort" => 0,
        "categoryImg" => "https://ossimg.forpicstore777.top/rajalottery/lotterycategory/lotterycategory_202504211530308pte.png",
        "wingoAmount" => null,
        "k3Amount" => null,
        "fiveDAmount" => null,
        "trxWingoAmount" => null
    ],
    [
        "id" => 3,
        "categoryCode" => "5D",
        "categoryName" => "5D彩票",
        "state" => 1,
        "sort" => 0,
        "categoryImg" => "https://ossimg.forpicstore777.top/rajalottery/lotterycategory/lotterycategory_20250421153042a2cb.png",
        "wingoAmount" => null,
        "k3Amount" => null,
        "fiveDAmount" => null,
        "trxWingoAmount" => null
    ]
];

$data['awardRecordList'] = [
    [
        "orderId" => 3680463,
        "userId" => 2796393,
        "userPhoto" => "1",
        "userName" => "917828775413",
        "gameName" => "Mines",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/TB_Chess/100.png",
        "imgUrl2" => "",
        "multiple" => 18.59,
        "bonusAmount" => 20.00,
        "multipleName" => "10-19.99",
        "createTime" => "2024-11-06 10:42:00"
    ],
    [
        "orderId" => 3680462,
        "userId" => 3868126,
        "userPhoto" => "1",
        "userName" => "919565594888",
        "gameName" => "Fortune Gems",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/109.png",
        "imgUrl2" => "",
        "multiple" => 26.67,
        "bonusAmount" => 50.00,
        "multipleName" => "20-29.99",
        "createTime" => "2024-11-06 10:42:00"
    ],
    [
        "orderId" => 3680461,
        "userId" => 4067380,
        "userPhoto" => "1",
        "userName" => "918971120563",
        "gameName" => "Fortune Gems 2",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/223.png",
        "imgUrl2" => "",
        "multiple" => 10.00,
        "bonusAmount" => 20.00,
        "multipleName" => "10-19.99",
        "createTime" => "2024-11-06 10:42:00"
    ],
    [
        "orderId" => 3680460,
        "userId" => 3868126,
        "userPhoto" => "1",
        "userName" => "919565594888",
        "gameName" => "Fortune Gems",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/109.png",
        "imgUrl2" => "",
        "multiple" => 26.67,
        "bonusAmount" => 50.00,
        "multipleName" => "20-29.99",
        "createTime" => "2024-11-06 10:42:00"
    ],
    [
        "orderId" => 3680459,
        "userId" => 3117774,
        "userPhoto" => "1",
        "userName" => "918003821973",
        "gameName" => "Fortune Gems 2",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/223.png",
        "imgUrl2" => "",
        "multiple" => 30.00,
        "bonusAmount" => 100.00,
        "multipleName" => "30-39.99",
        "createTime" => "2024-11-06 10:42:00"
    ]
];
$data['slot'] = [
    [
        "slotsTypeID" => 2,
        "slotsName" => "CQ9",
        "state" => 1,
        "vendorImg" => "https://ossimg.bdg123456.com/BDGWin/vendorlogo/vendorlogo_20240321183506uo8v.png"
    ],
    [
        "slotsTypeID" => 4,
        "slotsName" => "MG",
        "state" => 1,
        "vendorImg" => "https://ossimg.bdg123456.com/BDGWin/vendorlogo/vendorlogo_20240321183534v51y.png"
    ],
    [
        "slotsTypeID" => 6,
        "slotsName" => "JDB",
        "state" => 1,
        "vendorImg" => "https://ossimg.bdg123456.com/BDGWin/vendorlogo/vendorlogo_20240321183450ph8e.png"
    ],
    [
        "slotsTypeID" => 17,
        "slotsName" => "EVO_Electronic",
        "state" => 1,
        "vendorImg" => "https://ossimg.bdg123456.com/BDGWin/vendorlogo/vendorlogo_20240321183343jxf6.png"
    ],
    [
        "slotsTypeID" => 18,
        "slotsName" => "JILI",
        "state" => 1,
        "vendorImg" => "https://ossimg.bdg123456.com/BDGWin/vendorlogo/vendorlogo_20240321183353rwkf.png"
    ],
    [
        "slotsTypeID" => 12,
        "slotsName" => "AG_Electronic",
        "state" => 1,
        "vendorImg" => "https://ossimg.bdg123456.com/BDGWin/vendorlogo/vendorlogo_20240814164212nseb.png"
    ]
];
$data['video'] = [
    [
        "gameID" => "8737e1ef982bd7ba41ec02c1823626f9",
        "slotsTypeID" => 7,
        "slotsName" => "DG",
        "state" => 1,
        "vendorImg" => "https://ossimg.51game-game.com/51game/vendorlogo/vendorlogo_20250110025245pbdv.jpg"
    ],
    [
        "gameID" => "abdae315508ec2b531c87cadf4b790ae",
        "slotsTypeID" => 16,
        "slotsName" => "EVO_Video",
        "state" => 1,
        "vendorImg" => "https://ossimg.51game-game.com/51game/vendorlogo/vendorlogo_202501100252018omk.jpg"
    ],
     [
        "gameID" => "abdae315508ec2b531c87cadf4b790ae",
        "slotsTypeID" => 16,
        "slotsName" => "EVO_Video",
        "state" => 1,
        "vendorImg" => "https://ossimg.51game-game.com/51game/vendorlogo/vendorlogo_20250110025425mr38.jpg"
    ],
    [
        "gameID" => "a225b3ced269ae6545ce3750bcb15175",
        "slotsTypeID" => 10,
        "slotsName" => "SEXY_Video",
        "state" => 1,
        "vendorImg" => "https://ossimg.51game-game.com/51game/vendorlogo/vendorlogo_2025011002531327q7.jpg"
    ],
   
    [
        "gameID" => "709f3ade034d0eb105e087a0f8bebc09",
        "slotsTypeID" => 27,
        "slotsName" => "Motivation",
        "state" => 1,
        "vendorImg" => "https://bet444.top/felobet/game-icon/motivation-gaming.png"
    ],
     [
        "gameID" => "d0e052b031dfcdb08d1803f4bcc618ef",
        "slotsTypeID" => 26,
        "slotsName" => "AG_Gaming",
        "state" => 1,
        "vendorImg" => "https://bet444.top/felobet/game-icon/api/ezugi/ezugi.png"
    ],
    [
        "gameID" => "1e7f104c0b7235f481337d0d9506ee18",
        "slotsTypeID" => 27,
        "slotsName" => "SA gaming",
        "state" => 1,
        "vendorImg" => "https://bet444.top/felobet/game-icon/api/sagaming/sagaming.png"
			],
   
   
     [
        "gameID" => "38d36d194ec3b610e49904bf06bbaa68",
        "slotsTypeID" => 26,
        "slotsName" => "AG_Gaming",
        "state" => 1,
        "vendorImg" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/aggaming/AG_logo_black_vert.png"
    ],
    [
        "gameID" => "709f3ade034d0eb105e087a0f8bebc09",
        "slotsTypeID" => 27,
        "slotsName" => "Motivation",
        "state" => 1,
        "vendorImg" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/yeebet/Immortal-Roulette-ROU06.png"
    ],
     [
        "gameID" => "067a093c1258d306d8d4659713c30985",
        "slotsTypeID" => 26,
        "slotsName" => "AG_Gaming",
        "state" => 1,
        "vendorImg" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/xatsrgaming/Astarlogo.png"
    ],
];
$data['fish'] = [
    [
        "gameID" => "e794bf5717aca371152df192341fe68b",
        "gameNameEn" => "Paradise",
        "img" => "https://ossimg.yuk87k786d.com/sikkim/gamelogo/JILI/1.png",
        "vendorId" => 2,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        "gameID" => "e333695bcff28acdbecc641ae6ee2b23",
        "gameNameEn" => "OneShotFishing",
        "img" => "https://ossimg.91admin123admin.com/91club/gamelogo/JILI/20.png",
        "vendorId" => 2,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        "gameID" => "bdbb2665530867b57a3e3a42103fe39a",
        "gameNameEn" => "LuckyFishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/CQ9/AT05.png",
        "vendorId" => 2,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        "gameID" => "caacafe3f64a6279e10a378ede09ff38",
        "gameNameEn" => "Hero Fishing",
        "img" => "https://ossimg.yuk87k786d.com/sikkim/gamelogo/CQ9/AB3.png",
        "vendorId" => 2,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "67001",
        "gameID" => "9ec2a18752f83e45ccedde8dfeb0f6a7",
        "gameNameEn" => "Fighting Fishing",
        "img" => "https://ossimg.91admin123admin.com/91club/gamelogo/JILI/119.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "7001",
        "gameID" => "1145d7cd96518a5ba2f77cb14cb363c4",
        "gameNameEn" => "Dragon Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JDB/7001.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "7002",
        "gameID" => "6cef8d8ea517d86602db60fe9781b01b",
        "gameNameEn" => "Dragon Fishing II",
        "img" => "https://ossimg.yuk87k786d.com/sikkim/gamelogo/CQ9/GB8.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "7003",
        "gameID" => "6df463eabe5fcdaa033e1c89b9ffd162",
        "gameNameEn" => "CaiShen Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JDB/7003.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "7004",
        "gameID" => "89e967a8336fb8caad2c1b6d735588fe",
        "gameNameEn" => "Shade Dragons Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JDB/7004.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "7005",
        "gameID" => "877c97367d24925a11d342726eb0320f",
        "gameNameEn" => "Fishing YiLuFa",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JDB/7005.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "7006",
        "gameID" => "f691d904ea681ce449263f7e9cc47c35",
        "gameNameEn" => "DragonMaster",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JDB/7006.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "7007",
        "gameID" => "e453b811fd1782fd2ade1f93ee0dee32",
        "gameNameEn" => "Fishing Disco",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JDB/7007.png",
        "vendorId" => 6,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "1",
        "gameID" => "e794bf5717aca371152df192341fe68b",
        "gameNameEn" => "Royal Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/1.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "119",
        "gameID" => "9ec2a18752f83e45ccedde8dfeb0f6a7",
        "gameNameEn" => "All-star Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/119.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "20",
        "gameID" => "e333695bcff28acdbecc641ae6ee2b23",
        "gameNameEn" => "Bombing Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/20.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "212",
        "gameID" => "bbae6016f79f3df74e453eda164c08a4",
        "gameNameEn" => "Dinosaur Tycoon II",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/212.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "32",
        "gameID" => "3cf4a85cb6dcf4d8836c982c359cd72d",
        "gameNameEn" => "Jack Pot Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/32.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "42",
        "gameID" => "eef3e28f0e3e7b72cbca61e7924d00f1",
        "gameNameEn" => "Dinosaur Tycoon",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/42.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "60",
        "gameID" => "1200b82493e4788d038849bca884d773",
        "gameNameEn" => "Dragon Fortune",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/60.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "71",
        "gameID" => "f02ede19c5953fce22c6098d860dadf4",
        "gameNameEn" => "Boom Legend",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/71.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "74",
        "gameID" => "caacafe3f64a6279e10a378ede09ff38",
        "gameNameEn" => "Mega Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/74.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    [
        // "gameID" => "82",
        "gameID" => "71c68a4ddb63bdc8488114a08e603f1c",
        "gameNameEn" => "Happy Fishing",
        "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/82.png",
        "vendorId" => 18,
        "imgUrl2" => "",
        "customGameType" => 0
    ],
    // [
    //     "gameID" => "510",
    //     "gameNameEn" => "Fishing Wars",
    //     "img" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/V8Card/510.png",
    //     "vendorId" => 21,
    //     "imgUrl2" => "",
    //     "customGameType" => 0
    // ]
];

$data['flash'] = [
    [
        "game_name" => "Aviator",
        "gameID" => "a04d1f3eb8ccec8a4823bdf18e3f0e84",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/800_20250421220338955.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    [
        "game_name" => "Dice",
        "gameID" => "8a87aae7a3624d284306e9c6fe1b3e9c",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/102_20250421220818638.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    [
        "game_name" => "Goal",
        "gameID" => "c68a515f0b3b10eec96cf6d33299f4e2",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/105_20250421220747055.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    ['vendorId' => '18', "game_name" => "Chicken Road", "gameCode" => "2126c5c458316ba1f2df65b387b60408", "game_type" => "Instant", "img" => "https://bet444.top/felobet/game-icon/chicken-road.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Chicken Road 2", "gameCode" => "562b299961b0ec40f252a832453c67b0", "game_type" => "Instant", "img" => "https://bet444.top/felobet/game-icon/chicken-road-2.jpg", 'winOdds' => mt_rand(9000, 10000) / 100],
    [
        "game_name" => "Keno",
        "gameID" => "c311eb4bbba03b105d150504931f2479",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/106_20250421221642390.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    [
        "game_name" => "Mines",
        "gameID" => "5c4a12fb0a9b296d9b0d5f9e1cd41d65",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/SPRIBE/mines_20250422181633566.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    [
        "game_name" => "Mini Roulette",
        "gameID" => "9dc7ac6155c5a19c1cc204853e426367",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/104_20250421221445376.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    [
        "game_name" => "Plinko",
        "gameID" => "6ab7a4fe5161936012d6b06143918223",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/103_20250421221058225.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    [
        "game_name" => "Balloon",
        "gameID" => "de88f202c5a8beeaccabbd944f8acfbf",
        "game_type" => "CasinoTable",
        "img" => "https://bet444.top/felobet/game-icon/balloon.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    
    [
        "game_name" => "Hi Lo",
        "gameID" => "a669c993b0e1f1b7da100fcf95516bdf",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/101_20250421221204898.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    [
        "game_name" => "Hotline",
        "gameID" => "b31720b3cd65d917a1a96ef61a72b672",
        "game_type" => "CasinoTable",
        "img" => "https://ossimg.forpicstore777.top/rajalottery/gamelogo/TB_Chess/107_20250421221316094.png",
        "vendorId" => 23,
        "customGameType" => 0
    ],
    ['vendorId' => '18', "game_name" => "Chin Shi Huang", "gameCode" => "24da72b49b0dd0e5cbef9579d09d8981", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Chin-Shi-Huang.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "God Of Martial", "gameCode" => "21ef8a7ddd39836979170a2e7584e333", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/God-Of-Martial.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Hot Chilli", "gameCode" => "c845960c81d27d7880a636424e53964d", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Hot-Chilli.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Fortune Tree", "gameCode" => "6a7e156ceec5c581cd6b9251854fe504", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Fortune-Tree.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "War Of Dragons", "gameCode" => "4b1d7ffaf9f66e6152ea93a6d0e4215b", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/War-Of-Dragons.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Gem Party", "gameCode" => "756cf3c73a323b4bfec8d14864e3fada", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Gem-Party.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Lucky Ball", "gameCode" => "893669898cd25d9da589a384f1d004df", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Lucky-Ball.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Hyper Burst", "gameCode" => "a47b17970036b37c1347484cf6956920", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Hyper-Burst.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Shanghai Beauty", "gameCode" => "795d0cae623cbf34d7f1aa93bbcded28", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Shanghai-Beauty.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Fa Fa Fa", "gameCode" => "54c41adcf43fdb6d385e38bc09cd77ca", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Fa-Fa-Fa.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Candy Baby", "gameCode" => "2cc3b68cbcfacac2f7ef2fe19abc3c22", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Candy-Baby.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Hawaii Beauty", "gameCode" => "6409b758471b6df30c6b137b49f4d92e", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Hawaii-Beauty.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "SevenSevenSeven", "gameCode" => "61d46add6841aad4758288d68015eca6", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/SevenSevenSeven.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Bubble Beauty", "gameCode" => "a78d2ed972aab8ba06181cc43c54a425", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Bubble-Beauty.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "FortunePig", "gameCode" => "8488c76ee2afb8077fbd7eec62721215", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/FortunePig.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Crazy777", "gameCode" => "8c62471fd4e28c084a61811a3958f7a1", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Crazy777.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Bao boon chin", "gameCode" => "8c4ebb3dc5dcf7b7fe6a26d5aadd2c3d", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Bao-boon-chin.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Night City", "gameCode" => "78e29705f7c6084114f46a0aeeea1372", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Night-City.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Fengshen", "gameCode" => "09699fd0de13edbb6c4a194d7494640b", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Fengshen.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Crazy FaFaFa", "gameCode" => "a57a8d5176b54d4c825bd1eee8ab34df", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Crazy-FaFaFa.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "XiYangYang", "gameCode" => "5a962d0e31e0d4c0798db5f331327e4f", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/XiYangYang.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "DiamondParty", "gameCode" => "48d598e922e8c60643218ccda302af08", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/DiamondParty.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Golden Bank", "gameCode" => "c3f86b78938eab1b7f34159d98796e88", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Golden-Bank.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Dragon Treasure", "gameCode" => "c6955c14f6c28a6c2a0c28274fec7520", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Dragon-Treasure.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Charge Buffalo", "gameCode" => "984615c9385c42b3dad0db4a9ef89070", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Charge-Buffalo.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Lucky Goldbricks", "gameCode" => "d84ef530121953240116e3b2e93f6af4", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Lucky-Goldbricks.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Super Ace", "gameCode" => "bdfb23c974a2517198c5443adeea77a8", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Super-Ace.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Money Coming", "gameCode" => "4bceeb28b1a88c87d1ef518d7af2bba9", "game_type" => "Slot Game", "img" => "https://bet444.top/felobet/game-images/GAMEID_232.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Golden Queen", "gameCode" => "8de99455c2f23f6827666fd798eb80ef", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Golden-Queen.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Jungle King", "gameCode" => "4db0ec24ff55a685573c888efed47d7f", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Jungle-King.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Monkey Party", "gameCode" => "fd369a4a7486ff303beea267ec5c8eff", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Monkey-Party.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Boxing King", "gameCode" => "981f5f9675002fbeaaf24c4128b938d7", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Boxing-King.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Secret Treasure", "gameCode" => "1d1f267e3a078ade8e5ccd56582ac94f", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Secret-Treasure.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Pharaoh Treasure", "gameCode" => "c7a69ab382bd1ff0e6eb65b90a793bdd", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Pharaoh-Treasure.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Lucky Coming", "gameCode" => "ba858ec8e3b5e2b4da0d16b3a2330ca7", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Lucky-Coming.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Super Rich", "gameCode" => "b92f491a63ac84b106b056e9d46d35c5", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Super-Rich.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "RomaX", "gameCode" => "e5ff8e72418fcc608d72ea21cc65fb70", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/RomaX.png", 'winOdds' => mt_rand(9000, 10000) / 100],
    ['vendorId' => '18', "game_name" => "Golden Empire", "gameCode" => "490096198e28f770a3f85adb6ee49e0f", "game_type" => "Slot Game", "img" => "https://huidu-bucket.s3.ap-southeast-1.amazonaws.com/api/jili/Golden-Empire.png", 'winOdds' => mt_rand(9000, 10000) / 100]
];

$data['lottery'] = [
    [
        "id" => 1,
        "categoryCode" => "Win Go",
        "categoryName" => "WinGo彩票",
        "state" => 1,
        "sort" => 0,
        "categoryImg" => "https://ossimg.forpicstore777.top/rajalottery/lotterycategory/lotterycategory_202504211530201tr5.png",
        "wingoAmount" => null,
        "k3Amount" => null,
        "fiveDAmount" => null,
        "trxWingoAmount" => null
    ],
    [
        "id" => 2,
        "categoryCode" => "K3",
        "categoryName" => "K3彩票",
        "state" => 1,
        "sort" => 0,
        "categoryImg" => "https://ossimg.forpicstore777.top/rajalottery/lotterycategory/lotterycategory_202504211530308pte.png",
        "wingoAmount" => null,
        "k3Amount" => null,
        "fiveDAmount" => null,
        "trxWingoAmount" => null
    ],
    [
        "id" => 3,
        "categoryCode" => "5D",
        "categoryName" => "5D彩票",
        "state" => 1,
        "sort" => 0,
        "categoryImg" => "https://ossimg.forpicstore777.top/rajalottery/lotterycategory/lotterycategory_20250421153042a2cb.png",
        "wingoAmount" => null,
        "k3Amount" => null,
        "fiveDAmount" => null,
        "trxWingoAmount" => null
    ]
];

$data['awardRecordList'] = [
    [
        "orderId" => 3686187,
        "userId" => 5177592,
        "userPhoto" => "6",
        "userName" => "918354063640",
        "gameName" => "Crazy777",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/35.png",
        "imgUrl2" => "",
        "multiple" => 66.67,
        "bonusAmount" => 250.00,
        "multipleName" => "60-99999",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686186,
        "userId" => 535736,
        "userPhoto" => "1",
        "userName" => "959929202173",
        "gameName" => "Money Coming",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/51.png",
        "imgUrl2" => "",
        "multiple" => 20.00,
        "bonusAmount" => 100.00,
        "multipleName" => "20-29.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686185,
        "userId" => 6163018,
        "userPhoto" => "1",
        "userName" => "919166143942",
        "gameName" => "Wheel",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/236.png",
        "imgUrl2" => "",
        "multiple" => 14.00,
        "bonusAmount" => 20.00,
        "multipleName" => "10-19.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686184,
        "userId" => 6721420,
        "userPhoto" => "1",
        "userName" => "919510027410",
        "gameName" => "Fortune Gems 2",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/223.png",
        "imgUrl2" => "",
        "multiple" => 20.00,
        "bonusAmount" => 50.00,
        "multipleName" => "20-29.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686183,
        "userId" => 6065144,
        "userPhoto" => "20",
        "userName" => "916261265979",
        "gameName" => "Money Coming",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/51.png",
        "imgUrl2" => "",
        "multiple" => 20.00,
        "bonusAmount" => 50.00,
        "multipleName" => "20-29.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686182,
        "userId" => 3326510,
        "userPhoto" => "5",
        "userName" => "919521542981",
        "gameName" => "Money Coming",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/51.png",
        "imgUrl2" => "",
        "multiple" => 25.00,
        "bonusAmount" => 50.00,
        "multipleName" => "20-29.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686181,
        "userId" => 6166646,
        "userPhoto" => "4",
        "userName" => "918181815448",
        "gameName" => "Fortune Gems 2",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/223.png",
        "imgUrl2" => "",
        "multiple" => 10.67,
        "bonusAmount" => 20.00,
        "multipleName" => "10-19.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686180,
        "userId" => 6607199,
        "userPhoto" => "1",
        "userName" => "9106000020581",
        "gameName" => "Money Coming",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/51.png",
        "imgUrl2" => "",
        "multiple" => 10.00,
        "bonusAmount" => 50.00,
        "multipleName" => "10-19.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686179,
        "userId" => 1119113,
        "userPhoto" => "1",
        "userName" => "916264954165",
        "gameName" => "Boxing King",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/77.png",
        "imgUrl2" => "",
        "multiple" => 10.80,
        "bonusAmount" => 50.00,
        "multipleName" => "10-19.99",
        "createTime" => "2024-11-06 14:39:02"
    ],
    [
        "orderId" => 3686178,
        "userId" => 6065144,
        "userPhoto" => "20",
        "userName" => "916261265979",
        "gameName" => "Money Coming",
        "imgUrl" => "https://ossimg.bdg123456.com/BDGWin/gamelogo/JILI/51.png",
        "imgUrl2" => "",
        "multiple" => 10.00,
        "bonusAmount" => 50.00,
        "multipleName" => "10-19.99",
        "createTime" => "2024-11-06 14:39:02"
    ]
];
$data['chess'] = [
    [
        "slotsTypeID" => 19,
        "slotsName" => "Card365",
        "state" => 1,
        "vendorImg" => "https://ossimg.forpicstore777.top/rajalottery/vendorlogo/vendorlogo_202504261348472skx.png"
    ],
    [
        "slotsTypeID" => 21,
        "slotsName" => "V8Card",
        "state" => 1,
        "vendorImg" => "https://ossimg.forpicstore777.top/rajalottery/vendorlogo/vendorlogo_2025042711220294d7.png"
    ]
];
		
			
				$res['data'] = $data;
				$res['code'] = 0;
				$res['msg'] = 'Succeed';
				$res['msgCode'] = 0;
				http_response_code(200);
				echo json_encode($res);
			}
			else{
				$res['code'] = 5;
				$res['msg'] = 'Wrong signature';
				$res['msgCode'] = 3;
				http_response_code(200);
				echo json_encode($res);
			}
		}
		else{
			$res['code'] = 7;
			$res['msg'] = 'Param is Invalid';
			$res['msgCode'] = 6;
			http_response_code(200);
			echo json_encode($res);
		}		
	} else {		
		http_response_code(405);
		echo json_encode($res);
	}
	
	
?>






