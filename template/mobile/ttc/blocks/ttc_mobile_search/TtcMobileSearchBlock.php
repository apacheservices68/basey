<?php
namespace template\mobile\ttc\blocks\ttc_mobile_search;

use common\components\constants\object\Constant;
use common\components\zyz\ZyzHelpers;
use yii\base\Widget;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

class TtcMobileSearchBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_mobile_search';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $choice;
    public $page_number = 1;

    public function setParams($params){
        $this->choice = !empty($params['choice']) ? $params['choice'] : '';
    }

    public function init(){
        $p = q()->get('page_number', false);
        if($p) {
            $this->page_number = $p;
        }
    }

    public function run()
    {
        $this->renderContent();
    }

    protected function renderContent(){
        if (isset($this->block) && ($this->block != null)) {
            //Start working with tto_utils here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $results = null;
            $basePath = '@template/mobile/ttc/blocks/' . $this->id . '/views/';
            $this->setParams($params);

            $dataProvider = false;
            $summary = false;
            $sort = false;
            $filters = false;
            $extra_params = '';
            $categories = [];
            $to_date = time();

            // collect user input data
            $data = [
                'server' => [
                    'QUERY_STRING'    => !empty($_SERVER['QUERY_STRING']) ? $_SERVER['QUERY_STRING'] : '',
                    'REQUEST_URI'     => !empty($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '',
                    'REQUEST_TIME'    => !empty($_SERVER['REQUEST_TIME']) ? $_SERVER['REQUEST_TIME'] : '',
                    'HTTP_USER_AGENT' => !empty($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '',
                ],
                'search' => [
                    'isBackend' => false,
                    'params'    => 'google'
                ]
            ];

            $p = new HtmlPurifier();
            $p->options = array(
                'URI.AllowedSchemes' => array(
                    'http'  => true,
                    'https' => true,
                ));


            $mode = null !== q()->get('term') ? Html::encode($p->process(q()->get('term'))) : 'tat-ca';
            $sort_mode = null !== q()->get('sort') ? Html::encode($p->process(q()->get('sort'))) : null;
            $keyword = null !== q()->get('q') ? Html::encode($p->process(plainText(q()->get('q')))) : false;
            $dates = null;

            $extra_params .= null !== q()->get('q') ? '?q=' . Html::encode($p->process(q()->get('q'))) : '?q=';
            if (null !== q()->get('date')) {
                $dates = self::_exchangeDate(q()->get('date'));
                $extra_params .= null !== q()->get('date') ? '&date=' . Html::encode($p->process(q()->get('date'))) : '';
            }
            $extra_params .= null !== q()->get('text') ? '&text=' . Html::encode($p->process(q()->get('text'))) : '';
            $extra_params .= null !== q()->get('audio') ? '&audio=' . Html::encode($p->process(q()->get('audio'))) : '';
            $extra_params .= null !== q()->get('video') ? '&video=' . Html::encode($p->process(q()->get('video'))) : '';
            $extra_params .= null !== q()->get('gallery') ? '&gallery=' . Html::encode($p->process(q()->get('gallery'))) : '';
            $extra_params .= null !== q()->get('author') ? '&author=' . Html::encode($p->process(q()->get('author'))) : '';
            $extra_params .= null !== q()->get('sort') ? '&sort=' . Html::encode($p->process(q()->get('sort'))) : '';

            $filters = [
                ['id' => 'text', 'name' => 'Tin bài', 'selected' => null !== q()->get('text') ? true : false],
                ['id' => 'gallery', 'name' => 'Hình ảnh', 'selected' => null !== q()->get('gallery') ? true : false],
                ['id' => 'video', 'name' => 'Video', 'selected' => null !== q()->get('video') ? true : false],
                ['id' => 'audio', 'name' => 'Âm thanh', 'selected' => null !== q()->get('audio') ? true : false],
                ['id' => 'author', 'name' => 'Tác giả', 'selected' => null !== q()->get('author') ? true : false]
            ];

            // sort data
            $sort = [
                'score' => 'Liên quan',
                'date'  => 'Thời gian',
            ];

            // render categories and selected
            $selected = '-1';
            if ($mode != 'tat-ca' && $mode != 'gool') {
                $selectedTerm = z()->dbHelper->getTermBySlug($mode);
                $selected = isset($selectedTerm['id']) ? $selectedTerm['id'] : -1;
            }
            $size = Constants::NUMBER_ITEMS;
            #$categories = $this->getTermList($selected, $extra_params);

            if ($mode != 'gool') {

                if (z()->has('elastic') && z()->elastic->enable) {

                    $page = !empty(q()->get('page_number')) ? q()->get('page_number') - 1 : 0;

                    $base_query = [
                        //'min_score' => 0.3,
//                            'highlight' => [
//                                'pre_tags'   => ['<span style="color: #e32c24;">'],
//                                'post_tags'  => ['</span>'],
//                                'fields'     => [
//                                    'title'          => [
//                                        'fragment_size' => 1500,
//                                        'number_of_fragments' => 3,
//                                        'force_source' => true
//                                    ],
//                                    'title.folded'   => [
//                                        'fragment_size' => 1500,
//                                        'number_of_fragments' => 3,
//                                        'force_source' => true
//                                    ],
//                                    'author'         => [
//                                        'fragment_size' => 1500,
//                                        'number_of_fragments' => 3,
//                                        'force_source' => true
//                                    ],
//                                    'author.folded'  => [
//                                        'fragment_size' => 1500,
//                                        'number_of_fragments' => 3,
//                                        'force_source' => true
//                                    ],
//                                    'excerpt'        => [
//                                        'fragment_size' => 1500,
//                                        'number_of_fragments' => 3,
//                                        'force_source' => true
//                                    ],
//                                    'excerpt.folded' => [
//                                        'fragment_size' => 1500,
//                                        'number_of_fragments' => 3,
//                                        'force_source' => true
//                                    ],
//                                ]
//                            ],
                        'size'      => $size,
                        'from'      => $page * $size,
                    ];

                    // sort mode
                    if (!is_null($sort_mode)) {
                        if (!array_key_exists($sort_mode, static::getSortMode())) {
                            $base_query['sort'] = [
                                'date' => 'desc'
                            ];
                        } else {
                            $base_query['sort'] = [
                                'date' => $sort_mode
                            ];
                        }
                    }
                    // Hotfix
                    $base_query['sort'] = [
                        'date' => 'desc'
                    ];


                    // add priority for near date
                    $base_query['query']['bool']['should'][] = [
                        'range' => [
                            'published' => [
                                'gte'   => 'now-3d/M',
                                'boost' => 120
                            ]
                        ]
                    ];
                    $base_query['query']['bool']['should'][] = [
                        'range' => [
                            'published' => [
                                'gte'   => 'now-7d/M',
                                'boost' => 60
                            ]
                        ]
                    ];
                    $base_query['query']['bool']['should'][] = [
                        'range' => [
                            'published' => [
                                'gte'   => 'now-1M',
                                'boost' => 30
                            ]
                        ]
                    ];
                    $base_query['query']['bool']['should'][] = [
                        'range' => [
                            'published' => [
                                'gte'   => 'now-3M',
                                'boost' => 20
                            ]
                        ]
                    ];
                    $base_query['query']['bool']['should'][] = [
                        'range' => [
                            'published' => [
                                'gte'   => 'now-12M',
                                'boost' => 10
                            ]
                        ]
                    ];
                    $base_query['query']['bool']['should'][] = [
                        'range' => [
                            'published' => [
                                'gte'   => 'now-1y',
                                'boost' => 5
                            ]
                        ]
                    ];
                    $base_query['query']['bool']['should'][] = [
                        'range' => [
                            'published' => [
                                'gte'   => 'now-1y',
                                'boost' => 3
                            ]
                        ]
                    ];

                    // find by date
                    if (null !== $dates['to']) {
//                            $to_date = strtotime(str_replace('/', '-', $dates['to']) . ' 23:59:59');
//                            if ($to_date > time())
//                                $to_date = time();
                        $base_query['query']['bool']['must'][] = [
                            'range' => [
                                'date' => [
                                    'lte' => $to_date
                                ]
                            ]
                        ];

                    }

                    // query by keywords
                    if ($keyword !== false && trim($keyword) != '') {

                        $isAuthorSearch = null !== q()->get('author') ? 'should' : 'must';
                        $base_query['query']['bool'][$isAuthorSearch][] = [
                            'multi_match' => [
                                'query'    => $keyword,
                                'type'     => 'phrase',
                                'fields'   => [
                                    'title',
                                    'title.folded',
                                    'excerpt',
                                    'excerpt.folded',
                                ],
                                'analyzer' => 'my_standard',
                                'boost'    => 30,
                            ],
                        ];

                        $base_query['query']['bool']['should'][] = [
                            'multi_match' => [
                                'query'    => $keyword,
                                'type'     => 'phrase',
                                'fields'   => [
                                    'content',
                                    'content.folded',
                                ],
                                'analyzer' => 'my_standard',
                                'boost'    => 1,
                            ],
                        ];

                    }

                    // article must published
                    $base_query['query']['bool']['must'][] = [
                        'term' => [
                            'status' => Constant::OBJECT_STATUS_PUBLISHED
                        ],
                    ];

                    // filter to now
                    $base_query['query']['bool']['must'][] = [
                        'range' => [
                            'date' => [
                                'lte' => time()
                            ]
                        ]
                    ];

                    // query by term
                    if ($selected != '-1') {
                        $base_query['query']['bool']['must'][] = [
                            'term' => [
                                'categories.id' => $selected
                            ],
                        ];
                    }

                    // filter data
                    foreach ($filters as $filter) {
                        if ($filter['selected'])
                            switch ($filter['id']) {
                                case 'text':
                                    $base_query['query']['bool']['must'][] = ['term' => ['atype.text' => true]];
                                    break;
                                case 'gallery':
                                    $base_query['query']['bool']['must'][] = ['term' => ['atype.gallery' => true]];
                                    break;
                                case 'video':
                                    $base_query['query']['bool']['must'][] = ['term' => ['atype.video' => true]];
                                    break;
                                case 'audio':
                                    $base_query['query']['bool']['must'][] = ['term' => ['atype.audio' => true]];
                                    break;
                                case 'author':
                                    $base_query['query']['bool']['must'][] = [
                                        'match_phrase' => [
                                            'author.folded' => [
                                                'query'    => $keyword,
                                                'analyzer' => 'my_standard',
                                                'boost'    => 40,
                                            ],
                                        ],
                                    ];
                                    break;
                            }
                    }
                    $data['search']['params'] = 'es';

                    // perform search
                    $search_data = z()->elastic->searchObject($base_query);

                    // assgin data
                    if (!empty($search_data['data'])) {
                        foreach ($search_data['data'] as $key => $val){
                            $term_object = z()->dbHelper->getObjectDetailById($val['id']);
                            $search_data['data'][$key]['term_primary'] = !empty($term_object['term_primary']) ? $term_object['term_primary'] : '';
                        }
                        $dataProvider = $search_data['data'];
                    }

                    // get summary textsear
                    if (isset($search_data['took']) && isset($search_data['total'])) {
                        $page = $page == 0 ? 1 : $page + 1;
                        $summary = $page . '-' . $size . ' trong (<span class="summary_size">' . number_format(($search_data['total'])) . '</span>) kết quả.';
                    }
                    #summary = 'Khoảng ' . number_format(($search_data['total']), 0, ',', '.') . ' kết quả (' . ($search_data['took'] / 1000) . ' giây)';
                }


            }
            $hasNextPage = (count($dataProvider) < $size) ? false : true;
            if((q()->isAjax || !empty(q()->get('ajax')))) {
                return z()->controller->asJson([
                    'data' => z()->controller->renderPartial($basePath.'_list', [
                        'dataProvider' => $dataProvider
                    ]),
                    'page_number' => $this->page_number,
                    'hasNextPage' => $hasNextPage
                ]);
            }else {
                $page = isset($search_data) ? round($search_data['total'] / Constants::NUMBER_ITEMS) : 1;
                $size = isset($search_data) ? $search_data['total'] : 0;
                if ($this->choice == Constants::SEARCH_HEADER) {
                    echo $this->render($basePath . Constants::SEARCH_HEADER,
                        [
                            'size' => $size
                        ]
                    );
                } else {
                    echo $this->render(
                        $basePath . Constants::SEARCH_RESULT,
                        [
                            'hasNextPage' => $hasNextPage,
                            'data' => urlencode(serialize($data)),
                            'to_date' => $to_date,
                            'sort' => $sort,
                            'sort_mode' => $sort_mode,
                            'extra_params' => $extra_params,
                            'filter' => $filters,
                            'mode' => $mode,
                            'summary' => $summary,
                            'page' => $page,
                            'size' => $size,
                            'keyword' => $keyword,
                            'page_number' => $this->page_number,
                            'dataProvider' => $dataProvider
                        ]
                    );
                }
            }
        } else {
            echo '';
        }
    }

    /**
     * @param $url
     * @return mixed
     */
    public static function getAllDataFromAPI($url)
    {
        return json_decode(self::getURLContents($url));
    }

    /**
     * get data from curl result
     *
     * @param $url
     * @return mixed
     */
    protected static function getURLContents($url)
    {
        $contents = self::curlData($url);
        while (!$contents) {
            $contents = self::curlData($url);
        }
        return $contents;
    }

    /**
     * @return array
     */
    public static function getSortMode()
    {
        $tmp = [
            'desc' => [
                'msg'    => t('frontend', 'Mới nhất'),
                'active' => 0
            ],
            'asc'  => [
                'msg'    => t('frontend', 'Cũ nhất'),
                'active' => 0
            ]
        ];
        foreach ($tmp as $key => $val) {
            if (null !== q()->get('sort')) {
                if (trim(q()->get('sort')) === $key) {
                    $tmp[$key]['active'] = 1;
                }
            }
        }
        return $tmp;
    }

    /**
     *
     *
     * @param $date
     * @return null
     */
    private static function _exchangeDate($date)
    {
        $results = null;
        switch ($date) {
            case '24h':
                $results['from'] = time() - 86400;
                $results['to'] = time();
                break;
            case '7d':
                $results['from'] = time() - 86400 * 7;
                $results['to'] = time();
                break;
            case '30d':
                $results['from'] = time() - 86400 * 30;
                $results['to'] = time();
                break;
            case '12m':
                $results['from'] = time() - 86400 * 365;
                $results['to'] = time();
                break;
            default:
//                $results['from'] = 0;
//                $results['to'] = 0;
                break;
        }
        return $results;
    }


    /**
     * @return array
     */
    public static function getSortDate()
    {
        $tmp = [
            'all' => [
                'msg'    => t('frontend', 'Tất cả'),
                'active' => 0
            ],
            '24h' => [
                'msg'    => t('frontend', '24 giờ qua'),
                'active' => 0
            ],
            '7d'  => [
                'msg'    => t('frontend', '7 ngày qua'),
                'active' => 0
            ],
            '30d' => [
                'msg'    => t('frontend', '30 ngày qua'),
                'active' => 0
            ],
            '12m' => [
                'msg'    => t('frontend', '12 tháng qua'),
                'active' => 0
            ]
        ];
        foreach ($tmp as $key => $val) {
            if (null !== q()->get('date')) {
                if (trim(q()->get('date')) === $key) {
                    $tmp[$key]['active'] = 1;
                }
            }
        }
        return $tmp;
    }

    /**
     * get available time to filter
     *
     * @param $otherDate
     * @return array
     */
    public static function getTimeFilter($otherDate)
    {
        $result = [
            'all' => 'Tất cả',
            'd'   => '24 giờ qua',
            'w'   => '1 tuần qua',
            'm'   => '1 tháng qua',
            'y'   => '1 năm qua',
        ];
        if (!array_key_exists($otherDate, $result))
            $result[$otherDate] = $otherDate;
        return $result;
    }

    /**
     * curl to get data
     *
     * @param $url
     * @return mixed
     */
    protected static function curlData($url)
    {
        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_USERAGENT      => 'require',
            CURLOPT_HEADER         => false,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_TIMEOUT        => 60,
        ];
        $curl = curl_init();
        curl_setopt_array($curl, $options);
        $contents = curl_exec($curl);
        if (!$contents) {
            echo "ERROR!! " . curl_error($curl) . "\n";
        }
        curl_close($curl);
        return $contents;
    }

    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'choice' => 'Choice',
        ];
    }

    public function beforeBlockSave()
    {
        return true;
    }

    public function afterBlockSave()
    {
        return true;
    }
}