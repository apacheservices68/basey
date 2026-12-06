var vcMedia = function () {
    var d = [];

    function c(e) {
        if (!d[e]) {
            d[e] = b(e)
        }
        return d[e]
    }

    function a(e) {
        return e && (e.indexOf("http://") == 0 || e.indexOf("https://") == 0)
    }

    function b(e) {
        var f = {};
        var g = {
            domain: e.trimEnd("/")
        };
        f.thumbWidth = function (i, h) {
            if (a(i)) {
                return i
            }
            return String.format("{0}/thumb_w/{1}/{2}", g.domain, h, (i + "").trimStart("/"))
        };
        f.thumbZoom = function (h, j, i) {
            if (a(h)) {
                return h
            }
            try {
                return String.format("{0}/zoom/{1}_{2}/{3}", g.domain, j, i, (h + "").trimStart("/"))
            } catch (k) {
                console.log(h, j, i)
            }
            return ""
        };
        f.getAbsoluteUrl = function (h) {
            if (h == null || h === "") {
                h = "https://statictuoitre.mediacdn.vn/web_images/no-image.png"
            }
            if (a(h)) {
                return h
            }
            return String.format("{0}/{1}", g.domain, (h + "").trimStart("/"))
        };
        f.buildImage = function (j) {
            j = $.extend({
                src: "",
                title: "",
                href: "",
                width: 0,
                height: 0,
                attributes: []
            }, j);
            var m;
            var o = "";
            if (j.attributes.length > 0) {
                var n = [];
                for (var h = 0, k = j.attributes.length; h < k; h++) {
                    n.push(String.format('{0}="{1}"', j.attributes[h].name, j.attributes[h].value))
                }
                o = n.join(" ")
            }
            if (j.title && j.title != "") {
                j.title = j.title.htmlEncode()
            }
            if (j.width > 0) {
                if (j.height > 0) {
                    j.src = f.thumbZoom(j.src, j.width, j.height);
                    m = String.format("<img title='{1}' alt='{1}' src='{0}' width='{2}' height='{3}' {4} />", j.src, j.title.htmlEscape(), j.width, j.height, o)
                } else {
                    j.src = f.thumbWidth(j.src, j.width);
                    m = String.format("<img title='{1}' alt='{1}' src='{0}' width='{2}' {3} />", j.src, j.title.htmlEscape(), j.width, o)
                }
            } else {
                j.src = f.getAbsoluteUrl(j.src);
                m = String.format("<img title='{1}' alt='{1}' src='{0}' {2} />", j.src, j.title.htmlEscape(), o)
            }
            if (j.href != "") {
                m = String.format("<a href='{0}' title='{1}'>{2}</a>", j.href, j.title.htmlEscape(), m)
            }
            return m
        };
        return f
    }

    return {
        getInstanceForImage: function () {
            return c(appSettings.imageStorage)
        }
    }
}();
var ajax = function () {
    return {
        liveMatch: {
            getInfo: function (b, a) {
                $.ajax($.extend({
                    url: String.format("{0}/Handlers/LiveSport.ashx?matchId={1}&action=1&url=/livematch/{1}/info.htm", appSettings.ajaxDomain.trimEnd("/"), b),
                    xhrFields: {
                        withCredentials: true
                    }
                }, a))
            },
            getEvent: function (b, a) {
                $.ajax($.extend({
                    url: String.format("{0}/Handlers/LiveSport.ashx?matchId={1}&action=2&url=/livematch/{1}/event.htm", appSettings.ajaxDomain.trimEnd("/"), b),
                    xhrFields: {
                        withCredentials: true
                    }
                }, a))
            },
            getTimeline: function (b, a) {
                $.ajax($.extend({
                    url: String.format("{0}/Handlers/LiveSport.ashx?matchId={1}&action=3&url=/livematch/{1}/timeline.htm", appSettings.ajaxDomain.trimEnd("/"), b),
                    xhrFields: {
                        withCredentials: true
                    }
                }, a))
            },
            getAll: function (b, a) {
                $.ajax($.extend({
                    url: String.format("{0}/Handlers/LiveSport.ashx?matchId={1}&action=5&url=/livematch/{1}/all.htm", appSettings.ajaxDomain.trimEnd("/"), b),
                    xhrFields: {
                        withCredentials: true
                    }
                }, a))
            }
        }
    }
}(jQuery);
var liveSport = function () {
    var f = {
        getLiveMatch: 1,
        getLiveMatchEvent: 2,
        getLiveMatchTimeline: 3
    };
    var k = {
        firstYellow: 1,
        secondYellow: 2,
        red: 3
    };
    var B = {
        matchId: undefined,
        requestUrl: "/Handlers/LiveSport.ashx",
        updateTimeInterval: 15000,
        displayLiveMatchTimelineCallback: undefined,
        contentPlaceHolder: {
            status: $("#lblStatus"),
            scoreOfTeamA: $("#lblScoreA"),
            scoreOfTeamB: $("#lblScoreB"),
            stadium: $("#lblStadium"),
            referee: $("#lblReferee"),
            logoOfTeamA: $("#imgTeamA"),
            logoOfTeamB: $("#imgTeamB"),
            nameOfTeamA: $("#lblNameA"),
            nameOfTeamB: $("#lblNameB"),
            externInfo: $("#pnlExternInfo"),
            goal: $(".goal"),
            goalA: $("#pnlGoalA"),
            goalB: $("#pnlGoalB"),
            goalPenalty: $(".penalty"),
            goalPenaltyA: $("#pnlGoalPenaltyA"),
            goalPenaltyB: $("#pnlGoalPenaltyB"),
            card: $(".card"),
            cardA: $("#pnlCardA"),
            cardB: $("#pnlCardB"),
            exchange: $(".exchange"),
            exchangeA: $("#pnlExchangeA"),
            exchangeB: $("#pnlExchangeB"),
            timeline: $("#pnlTimeline"),
            infoBeforeMatch: $("#pnlInfomationBeforeMatch")
        }
    };
    var o = {
        liveMatch: {
            id: "Id",
            title: "Title",
            teamA: "TeamA",
            teamB: "TeamB",
            logoTeamA: "LogoTeamA",
            logoTeamB: "LogoTeamB",
            scoreOfTeamA: "ScoreOfTeamA",
            scoreOfTeamB: "ScoreOfTeamB",
            stadium: "Stadium",
            referee: "Referee",
            beginFirstHalf: "BeginFirstHalf",
            finishFirstHalf: "FinishFirstHalf",
            beginSecondHalf: "BeginSecondHalf",
            finishSecondHalf: "FinishSecondHalf",
            beginFirstExtraTime: "BeginFirstExtraTime",
            finishFirstExtraTime: "FinishFirstExtraTime",
            beginSecondExtraTime: "BeginSecondExtraTime",
            finishSecondExtraTime: "FinishSecondExtraTime",
            isPenalty: "IsPenalty",
            matchFinished: "MatchFinished",
            timeOfMatchBegin: "TimeOfMatchBegin",
            timeOfFinishFirstHalf: "TimeOfFinishFirstHalf",
            timeOfBeginSecondHalf: "TimeOfBeginSecondHalf",
            timeOfFinishSecondHalf: "TimeOfFinishSecondHalf",
            timeOfBeginFirstExtraTime: "TimeOfBeginFirstExtraTime",
            timeOfFinishFirstExtraTime: "TimeOfFinishFirstExtraTime",
            timeOfBeginSecondExtraTime: "TimeOfBeginSecondExtraTime",
            timeOfFinishSecondExtraTime: "TimeOfFinishSecondExtraTime",
            timeOfMatchFinished: "TimeOfMatchFinished",
            status: "Status",
            statusstring: "StatusString",
            infomationBeforeMatch: "InfomationBeforeMatch"
        },
        liveMatchEvent: {
            id: "Id",
            inMinute: "InMinute",
            eventType: "EventType",
            isTeamA: "IsTeamA",
            playerName: "PlayerName",
            playerNameOut: "PlayerNameOut",
            turn: "Turn",
            isGoal: "IsGoal"
        },
        liveMatchTimeline: {
            id: "Id",
            liveMatchId: "LiveMatchId",
            inMinute: "InMinute",
            eventType: "EventType",
            description: "Description",
            videoKey: "VideoKey",
            videoAvatar: "VideoAvatar",
            images: "Images",
            extraTime: "ExtraTime",
            status: "Status",
            videoUrl: "VideoUrl",
            type: "Type",
            location: "Location",
        }
    };
    var D = {
        inMinute: 0,
        extraTime: 0,
        isEnd: false,
        isLoadingLiveMatchTimeline: false,
        isLoadingLiveMatch: false,
        isLoadingLiveMatchEvent: false,
        isSignalDisconnected: false,
    };
    var F;
    var l = [];
    var E = [];
    var n = true;
    var w;

    function i() {
        $(".live-countdown .finished").hide();
        $(".live-countdown .isBegin").hide();
        clearInterval(w);
        $(".live-countdown .coutingsignalr").hide();
        w = setInterval(function () {
            var H = parseInt($(".live-countdown .time").text());
            $(".live-countdown .time").text(H > 0 ? H - 1 : B.updateTimeInterval / 1000)
        }, 1000)
    }

    function v(H) {
        h(H);
        return
    }

    function h(K) {
        if (K != null) {
            $(".match-info").show();
            D.isEnd = K[o.liveMatch.statusstring] == "Káº¿t thĂºc";
            B.contentPlaceHolder.status.text(K[o.liveMatch.statusstring]);
            B.contentPlaceHolder.scoreOfTeamA.text(K[o.liveMatch.scoreOfTeamA]);
            B.contentPlaceHolder.scoreOfTeamB.text(K[o.liveMatch.scoreOfTeamB]);
            B.contentPlaceHolder.stadium.text(K[o.liveMatch.stadium]);
            B.contentPlaceHolder.referee.text(K[o.liveMatch.referee]);
            B.contentPlaceHolder.nameOfTeamA.text(K[o.liveMatch.teamA]);
            B.contentPlaceHolder.nameOfTeamB.text(K[o.liveMatch.teamB]);
            var J = K[o.liveMatch.logoTeamA];
            if (J.indexOf("http") !== 0) {
                J = vcMedia.getInstanceForImage().thumbZoom(J, 100, 100)
            }
            var H = K[o.liveMatch.logoTeamB];
            if (J.indexOf("http") !== 0) {
                H = vcMedia.getInstanceForImage().thumbZoom(H, 100, 100)
            }
            B.contentPlaceHolder.logoOfTeamA.attr("src", J);
            B.contentPlaceHolder.logoOfTeamB.attr("src", H);
            var I = B.contentPlaceHolder.infoBeforeMatch.html();
            B.contentPlaceHolder.infoBeforeMatch.html(K[o.liveMatch.infomationBeforeMatch]);
            if (D.isEnd) {
                $("#countDown").hide()
            }
            if (n) {
                if (D.isEnd) {
                    $(".live-tab").hide();
                    $(".live-tab.beforematch").show();
                    $(".live-tab.running").show();
                    $(".live-tab.running").click()
                } else {
                    var L = K[o.liveMatch.statusstring];
                    if (L == "ChÆ°a báº¯t Ä‘áº§u") {
                        $(".live-tab").hide();
                        $(".live-tab.beforematch").show();
                        $(".live-tab.beforematch").click()
                    } else {
                        $(".live-tab").hide();
                        $(".live-tab.beforematch").show();
                        $(".live-tab.running").show();
                        $(".live-tab.running").first().click()
                    }
                }
            }
            n = false
        }
    }

    function q(H) {
        A(H);
        return
    }

    function A(K) {
        if (K == null || K.length == 0) {
            B.contentPlaceHolder.externInfo.hide();
            return
        }
        if (K != null) {
            B.contentPlaceHolder.externInfo.show();
            if (K.length > 0) {
                var M = K[0];
                if (M != null && M.length > 0) {
                    var J = [];
                    var I = [];
                    for (var H = 0, N = M.length; H < N; H++) {
                        var L = M[H];
                        if (L[o.liveMatchEvent.isTeamA] === true) {
                            J.push(String.format('<div class="goal-detail clearfix"><a href="javascript:;;" title="{0}">{0}&nbsp;<i class="icon icon-goal inline-block mgr4"></i><b>{1}\'</b></a></div>', L[o.liveMatchEvent.playerName], L[o.liveMatchEvent.inMinute]))
                        } else {
                            I.push(String.format('<div class="goal-detail clearfix"><a href="javascript:;;" title="{0}"><b>{1}\'</b>&nbsp;<i class="icon icon-goal inline-block mgr4"></i>{0}</a></div>', L[o.liveMatchEvent.playerName], L[o.liveMatchEvent.inMinute]))
                        }
                    }
                    if (J.length > 0) {
                        B.contentPlaceHolder.goalA.html(J.join(""));
                        B.contentPlaceHolder.goalA.show()
                    } else {
                        B.contentPlaceHolder.goalA.remove()
                    }
                    if (I.length > 0) {
                        B.contentPlaceHolder.goalB.html(I.join(""));
                        B.contentPlaceHolder.goalB.show()
                    } else {
                        B.contentPlaceHolder.goalB.remove()
                    }
                    equalheight(B.contentPlaceHolder.goal)
                } else {
                    B.contentPlaceHolder.goal.remove()
                }
            } else {
                B.contentPlaceHolder.goal.remove()
            }
            if (K.length > 1) {
                var M = K[1];
                if (M != null && M.length > 0) {
                    var J = [];
                    var I = [];
                    for (var H = 0, N = M.length; H < N; H++) {
                        var L = M[H];
                        var O = "";
                        switch (L[o.liveMatchEvent.eventType]) {
                            case k.firstYellow:
                                O = "icon-card yellow-card";
                                break;
                            case k.secondYellow:
                                O = "icon-db-yellow-card yellow-card";
                                break;
                            case k.red:
                                O = "icon-card red-card";
                                break
                        }
                        if (L[o.liveMatchEvent.isTeamA]) {
                            J.push(String.format('<div class="card-detail clearfix"><a href="javascript:;;" title="{0}">{0}&nbsp;<i class="icon {2} inline-block mgr4"></i><b>{1}\'</b></a></div>', L[o.liveMatchEvent.playerName], L[o.liveMatchEvent.inMinute], O))
                        } else {
                            I.push(String.format('<div class="card-detail clearfix"><a href="javascript:;;" title="{0}"><b>{1}\'</b>&nbsp;<i class="icon {2} inline-block mgr4"></i>{0}</a></div>', L[o.liveMatchEvent.playerName], L[o.liveMatchEvent.inMinute], O))
                        }
                    }
                    if (J.length > 0) {
                        B.contentPlaceHolder.cardA.html(J.join(""));
                        B.contentPlaceHolder.cardA.show()
                    } else {
                        B.contentPlaceHolder.cardA.remove()
                    }
                    if (I.length > 0) {
                        B.contentPlaceHolder.cardB.html(I.join(""));
                        B.contentPlaceHolder.cardB.show()
                    } else {
                        B.contentPlaceHolder.cardB.remove()
                    }
                    equalheight(B.contentPlaceHolder.card)
                } else {
                    B.contentPlaceHolder.card.remove()
                }
            } else {
                B.contentPlaceHolder.card.remove()
            }
            if (K.length > 2) {
                var M = K[2];
                if (M != null && M.length > 0) {
                    var J = [];
                    var I = [];
                    for (var H = 0, N = M.length; H < N; H++) {
                        var L = M[H];
                        if (L[o.liveMatchEvent.isTeamA]) {
                            J.push(String.format('<div class="exchange-detail clearfix"><span class="player-left">{1}</span><i class="icon icon-substitute inline-block mgr4 mgl4"></i><span class="player-right">{2}</span><span>&nbsp;<b>{0}</b></span></div>', L[o.liveMatchEvent.inMinute] + "'", L[o.liveMatchEvent.playerName], L[o.liveMatchEvent.playerNameOut]))
                        } else {
                            I.push(String.format('<div class="exchange-detail clearfix"><span><b>{0}</b>&nbsp;</span><span class="player-left">{1}</span><i class="icon icon-substitute inline-block mgr4 mgl4"></i><span class="player-right">{2}</span></div>', L[o.liveMatchEvent.inMinute] + "'", L[o.liveMatchEvent.playerName], L[o.liveMatchEvent.playerNameOut]))
                        }
                    }
                    if (J.length > 0) {
                        B.contentPlaceHolder.exchangeA.html(J.join(""));
                        B.contentPlaceHolder.exchangeA.show()
                    } else {
                        B.contentPlaceHolder.exchangeA.remove()
                    }
                    if (I.length > 0) {
                        B.contentPlaceHolder.exchangeB.html(I.join(""));
                        B.contentPlaceHolder.exchangeB.show()
                    } else {
                        B.contentPlaceHolder.exchangeB.remove()
                    }
                    equalheight(B.contentPlaceHolder.exchange)
                } else {
                    B.contentPlaceHolder.exchange.remove()
                }
            } else {
                B.contentPlaceHolder.exchange.remove()
            }
            if (K.length > 3) {
                var M = K[3];
                if (M != null && M.length > 0) {
                    var J = [];
                    var I = [];
                    for (var H = 0, N = M.length; H < N; H++) {
                        var L = M[H];
                        if (L[o.liveMatchEvent.isTeamA] === true) {
                            J.push(String.format('<div class="penalty-detail clearfix"><span class="player-left">{2}</span><i class="icon {1} inline-block mgl4"></i><span>&nbsp;<b>{0}</b></span></div>', L[o.liveMatchEvent.turn], L[o.liveMatchEvent.isGoal] ? "icon-penalty" : "icon-penalty-miss", L[o.liveMatchEvent.playerName]))
                        } else {
                            I.push(String.format('<div class="penalty-detail clearfix"><span><b>{0}</b>&nbsp;</span><i class="icon {1} inline-block mgr4"></i><span class="player-left">{2}</span></div>', L[o.liveMatchEvent.turn], L[o.liveMatchEvent.isGoal] ? "icon-penalty" : "icon-penalty-miss", L[o.liveMatchEvent.playerName]))
                        }
                    }
                    if (J.length > 0) {
                        B.contentPlaceHolder.goalPenaltyA.html(J.join(""));
                        B.contentPlaceHolder.goalPenaltyA.show()
                    } else {
                        B.contentPlaceHolder.goalPenaltyA.remove()
                    }
                    if (I.length > 0) {
                        B.contentPlaceHolder.goalPenaltyB.html(I.join(""));
                        B.contentPlaceHolder.goalPenaltyB.show()
                    } else {
                        B.contentPlaceHolder.goalPenaltyB.remove()
                    }
                } else {
                    B.contentPlaceHolder.goalPenalty.remove()
                }
                equalheight(B.contentPlaceHolder.goalPenalty)
            } else {
                B.contentPlaceHolder.goalPenalty.remove()
            }
        }
    }

    function c(H) {
        x(H);
        return
    }

    function x(K) {
        if (K != null && K.length > 0) {
            var J = [];
            var Q = [];
            for (var H = 0, P = K.length; H < P; H++) {
                var I = K[H];
                J.push(e(I));
                var O = I[o.liveMatchTimeline.id];
                Q.push(O)
            }
            try {
                var L = B.contentPlaceHolder.timeline.children();
                if (L.length > 0) {
                    L.each(function () {
                        if ($.inArray(parseInt($(this).attr("rel")), Q) == -1) {
                            $(this).remove()
                        }
                    })
                }
            } catch (M) {
            }
            var N = J.slice();
            l.push.apply(l, N.reverse());
            if (B.contentPlaceHolder.timeline.children().length == 0) {
                B.contentPlaceHolder.timeline.html(J.join(""))
            } else {
                B.contentPlaceHolder.timeline.children().first().before(J.join(""))
            }
            D.inMinute = K[0][o.liveMatchTimeline.inMinute];
            D.extraTime = K[0][o.liveMatchTimeline.extraTime];
            z(B.displayLiveMatchTimelineCallback)
        } else {
            B.contentPlaceHolder.timeline.children().remove()
        }
    }

    function e(H) {
        var I = [];
        I.push(String.format('<div class="timeline-row" id="timeline-row-{0}" rel="{0}" processed="0"><ul class="row-item">', H[o.liveMatchTimeline.id]));
        I.push(b(H));
        I.push(j(H));
        I.push("</ul></div>");
        var L = I.join("");
        var J = H[o.liveMatchTimeline.id];
        if (E.length > 0 && E[J] != null) {
            if (E[J] != L) {
                var K = $(String.format("#timeline-row-{0}", J));
                if (K.length > 0) {
                    K.replaceWith(L);
                    E[J] = L
                }
            }
            return ""
        }
        E[J] = L;
        return L
    }

    function z(H) {
        if (typeof H == "function") {
            H()
        }
    }

    function b(H) {
        if (H[o.liveMatchTimeline.extraTime] > 0) {
            return String.format('<li class="time-left clearfix"><div id="info_2284"><span class="minute">{0}</span></div></li>', String.format("{0}+{1}'", H[o.liveMatchTimeline.inMinute], H[o.liveMatchTimeline.extraTime]))
        } else {
            return String.format('<li class="time-left clearfix"><div id="info_2284"><span class="minute">{0}</span></div></li>', String.format("{0}'", H[o.liveMatchTimeline.inMinute]))
        }
    }

    function G(I) {
        var H = "";
        switch (I) {
            case 0:
                return "iconx icon-match-start";
            case 1:
                return "iconx icon-goal";
            case 14:
                return "iconx icon-talk-miss";
            case 2:
                return "iconx icon-notice";
            case 3:
                return "iconx icon-penalty";
            case 4:
                return "iconx icon-penalty-miss";
            case 5:
                return "iconx icon-card yellow-card";
            case 6:
                return "iconx icon-db-yellow-card yellow-card";
            case 7:
                return "iconx icon-card red-card";
            case 8:
                return "iconx icon-substitute";
            case 9:
                return "iconx icon-injure";
            case 10:
                return "iconx icon-assist";
            case 11:
                return "iconx icon-conflict";
            case 12:
                return "iconx icon-match-end";
            case 13:
                return "iconx icon-comments";
            default:
                return "circle"
        }
    }

    function y(H) {
        switch (H) {
            case 0:
                return "Báº¯t Ä‘áº§u tráº­n Ä‘áº¥u";
            case 1:
                return "VĂ o !!!";
            case 14:
                return "ChuyĂªn gia bĂ¬nh luáº­n";
            case 2:
                return "CÆ¡ há»™i";
            case 3:
                return "Pennalty VĂ o !!!";
            case 4:
                return "Pennalty , KhĂ´ng VĂ o !!!";
            case 5:
                return "Tháº» VĂ ng";
            case 6:
                return "Tháº» vĂ ng thá»© 2";
            case 7:
                return "Tháº» Ä‘á»";
            case 8:
                return "Thay cáº§u thá»§";
            case 9:
                return "Cháº¥n thÆ°Æ¡ng";
            case 10:
                return "Kiáº¿n thiáº¿t";
            case 11:
                return "Xung Ä‘á»™t";
            case 12:
                return "Tráº­n Ä‘áº¥u káº¿t thĂºc";
            case 13:
                return "BĂ¬nh luáº­n ";
            default:
                return "Tiáº¿p tá»¥c tráº­n Ä‘áº¥u"
        }
    }

    function C(H) {
        return String.format('<input class="comment-box" rel="{0}" type="text" placeHolder="BĂ¬nh luáº­n cá»§a báº¡n..."/>', H)
    }

    function m(J) {
        var L = J;
        if (J.indexOf("<li>") !== 0 && J != "") {
            L = "";
            var K = J.split(";");
            if (K.length > 0) {
                for (var H = 0; H < K.length; H++) {
                    var I = K[H];
                    if (I.indexOf("http") !== 0 && I != "") {
                        I = vcMedia.getInstanceForImage().thumbZoom(I, 490, 300)
                    }
                    if (I.indexOf("http") === 0) {
                        L += '<li><img title="" alt="" src="' + I + '" width="490" height="300" /></li>'
                    }
                }
            }
        }
        return L
    }

    function j(H) {
        var I = H[o.liveMatchTimeline.images];
        var J = m(I);
        return String.format('<li class="time-right"><div class="icon_timelinematch"><div class="{3}"></div><div class="evt_match">{4}</div></div><div class="timeline-des">{0}</div>{1}<div><div class="image-timeline mgt8"><ul>{2}</ul></div></div></li>', H[o.liveMatchTimeline.description], H[o.liveMatchTimeline.videoKey] != "" ? String.format('<div class="mgt8">{0}</div>', t(H[o.liveMatchTimeline.id], H[o.liveMatchTimeline.videoKey], 640, 351, H[o.liveMatchTimeline.videoAvatar], H[o.liveMatchTimeline.videoUrl].replace("tuoitre/https://hls.tuoitre.vn", ""), H[o.liveMatchTimeline.location])) : "", J, G(H[o.liveMatchTimeline.eventType]), y(H[o.liveMatchTimeline.eventType]));
        return String.format('<div class="timeline-body"><div class="icon_timelinematch"><div class="{6}"></div><div class="evt_match">{7}</div></div><div class="timeline-content"><div class="timeline-content-txt">{0}</div>{1}<ul class="timeline-photo">{2}</ul>{4}</div><div class="clearfix live-sport-stt">{5}</div>{3}</div>', H[o.liveMatchTimeline.description], H[o.liveMatchTimeline.videoKey] != "" ? String.format('<div class="mgt8">{0}</div>', t(H[o.liveMatchTimeline.id], H[o.liveMatchTimeline.videoKey], 443, 270, H[o.liveMatchTimeline.videoAvatar], H[o.liveMatchTimeline.videoUrl].replace("tuoitre/https://hls.tuoitre.vn", ""), H[o.liveMatchTimeline.location])) : "", J, "", String.format('<a href="javascript:void(0);" title="Loading..." data-url="{0}" class="lazy likesharefb livesport-likesharefb" />', String.format("{0}/livematchtimeline-{1}.htm", $("link[rel=canonical]").attr("href").replace(".htm", ""), H[o.liveMatchTimeline.id])), C(H[o.liveMatchTimeline.id]), G(H[o.liveMatchTimeline.eventType]), y(H[o.liveMatchTimeline.eventType]))
    }

    function r(M, I, J, L, K, H) {
        return String.format('<iframe width="{4}" height="{5}" src="{0}/1.1/?_site=tuoitre&stgdmn=hls.tuoitre.vn&vid={1}&amp;_info={2}&amp;location={3}&amp;_admParamTvc=0;1;2;3" frameborder="0" allowfullscreen="" webkitallowfullscreen="" mozallowfullscreen="" oallowfullscreen="" msallowfullscreen="" scrolling="no"></iframe>', appSettings.videoplayer, K, M, H, I, J)
    }

    function t(K, N, H, J, M, L, I) {
        var O = "";
        if (L.trimStart("/tuoitre")) {
            O = L.replace("/tuoitre/", "")
        }
        if (L.trimStart("/")) {
            L = L.replace("/", "")
        }
        return String.format('<div class="VCSortableInPreviewMode pos-rlt" type="VideoStream" data-src="{0}/1.1/?_site=tuoitre&vid={1}&amp;_info={2}" data-filename="{6}" data-key="{2}" data-width="{3}" data-height="{4}" videoid="{5}" style="text-align: center;"></div>', appSettings.videoplayer, L, N, H, J, K, O)
    }

    function a(P, K, L, R, N, O, J) {
        var I = "0;0;0;0";
        try {
            I = admParamTvc()
        } catch (Q) {
            console.log("Loi video moi:" + Q)
        }
        O = O.replace("http://vmobile.vcmedia.vn/", "").replace("\\", "/");
        var M = "";
        if (J && J.length > 0) {
            M += "&location=" + J
        }
        M += "&vid=" + O + "&autoplay=false&_info=" + P + "&_admParamTvc=" + I;
        var H = appSettings.videoplayer + "/1.1/?_site=tuoitre" + M;
        return '<iframe width="' + K + '" height="' + L + '" src="' + H + '" frameborder="0" allowfullscreen scrolling="no"/>'
    }

    function s() {
        u()
    }

    function u() {
        if (D.isLoadingLiveMatch) {
            return
        }
        D.isLoadingLiveMatch = true;
        ajax.liveMatch.getAll(B.matchId, {
            timeout: 8000,
            dataType: "JSON",
            error: function (H) {
                D.isLoadingLiveMatch = false
            },
            success: function (I) {
                var J = I;
                try {
                    var K = J.LiveMatch;
                    if (typeof(K) != "undefined") {
                        v(K)
                    }
                    var H = J.LiveMatchEvent;
                    if (typeof(H) != "undefined") {
                        q(H)
                    }
                    var M = J.LiveMatchTimeLine;
                    c(M);
                    if (D.isEnd) {
                        clearInterval(F);
                        B.contentPlaceHolder.timeline.html(l.join(""));
                        z(B.displayLiveMatchTimelineCallback)
                    } else {
                        p()
                    }
                } catch (L) {
                    console.log(L)
                }
                D.isLoadingLiveMatch = false;
                videoHD.isAd = true;
                videoHD.init(".livesport-content", {
                    type: videoHD.videoType.stream
                });
                videoInContent.init(".livesport-content")
            }
        })
    }

    function p() {
        if (false) {
            SignalRConfig.startSignalr({
                channel: "tuoitre",
                type: signalRType.liveSport,
                endpoint: appSettings.signalrHost,
                id: B.matchId,
                onReceiveSignal: g,
                onDisconnected: d
            })
        } else {
            d()
        }
    }

    function d() {
        console.log("switch to normal mode");
        if (D.isEnd) {
            console.log("match finished!")
        } else {
            if (F == undefined) {
                console.log("interval started!", B.updateTimeInterval);
                i();
                F = setInterval(function () {
                    s()
                }, B.updateTimeInterval)
            }
        }
    }

    function g(K) {
        var I = K;
        var L = I.LiveMatch;
        if (typeof(L) != "undefined") {
            v(L)
        }
        var H = I.LiveMatchEvent;
        if (typeof(H) != "undefined") {
            q(H)
        }
        var J = I.LiveMatchTimeLine;
        c(J)
    }

    String.prototype.trimStart = function (I) {
        if (this.length == 0) {
            return this
        }
        I = I ? I : " ";
        var H = 0;
        for (; this.charAt(H) == I && H < this.length; H++) {
        }
        return this.substring(H)
    };
    String.prototype.trimEnd = function (I) {
        I = I ? I : " ";
        var H = this.length - 1;
        for (; H >= 0 && this.charAt(H) == I; H--) {
        }
        return this.substring(0, H + 1)
    };
    String.prototype.trim = function (H) {
        return this.trimStart(H).trimEnd(H)
    };
    return {
        init: function (H) {
            B = $.extend(B, H);
            if (B.matchId == "") {
                return
            }
            s();
            $("#tabs .tab-ul .live-tab").click(function () {
                $("#tabs .tab-ul .live-tab").removeClass("active");
                $(this).addClass("active");
                $("#tabs .tab").hide();
                var I = $("#tabs .tab-ul .live-tab.active a").attr("href");
                $(I).show()
            });
            $(".ico-toggle.toggle-content").click(function () {
                var I = $(this);
                $(".boxtisotop1.togglable").stop(true, true).slideToggle(function () {
                    I.toggleClass("active");
                    if (I.hasClass("active")) {
                        $("body,html").animate({
                            scrollTop: $(".livesport-content").offset().top
                        }, 1000)
                    }
                })
            })
        },
        buildVideoEmbedCode: function (N, I, J, K, L, M, H) {
            return a(N, I, J, K, L, M, H)
        }
    }
}(jQuery);