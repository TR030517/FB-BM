<?php
/**
 * Facebook 矩阵多图自动发布独立程序（全量所有权版本 - 本地目录动态扫描完美版）
 * 【新增特性】一键拨打电话原生 CTA 按钮 (CALL_NOW) + 文本兜底双重保障
 */

// =================【配置区域】=================

// 1. 已注入最新有效 accounts 权限 Token 的主页资产矩阵（最新全量清洗去重版本）
$pageMatrix = [
    [
        "name" => "Tong Ren Tang Massage",
        "id" => "1129161953605040",
        "access_token" => "EAAOwgUANlsIBRZBSHNHtLW68c1Lecef3m59GAveNjSDVTnxDolQe7rqn402m93YI0MMrjey7SxadxLYnIZAEFiCcLnfs340PpB4aaUYvI1vIEi8okvG9kLFi8KROOhkM9c2ek8Dzj0Spy2KgLgprdrjycODuJu7ztSkKS4RVdvBE3e3eNsZBjmpYW8jVx84b9nLY14JtVBiOQFyJDrZCoTXyxZBgfkIM5aB46aftRQB5EvRV8kFNeejdY",
        "phone" => "+15055014200"
    ],
    [
        "name" => "Gem Spa",
        "id" => "1132406863297113",
        "access_token" => "EAAOwgUANlsIBR6PHRwck5WDAkyIOyZAb7okWmeZCthPKepQtmKU605CQVK2xFgJhGM9MZB0KIDbt6I20aEigZC8Yf0GjogAadiXMwdUMyVFXRUJgJLtkRXjrMzmIt1TKQ6FriFr0QfOEpLY4ayRbGYaH2co35fOWT0WXEv0i7nROSp6IdOZAXb3Rp6jrvFNnLBnINExk4CZCA5H40YVgwcaXfS916mpU8SFGv1KfdT1LJpxdPsra6O6ahM",
        "phone" => "+16232518928"
    ],
    [
        "name" => "Aromatherapy Spa",
        "id" => "1023459764194114",
        "access_token" => "EAAOwgUANlsIBR9TdzgvmaOHS9G3ZCbUkFZCTpU9JpKZCenhrL26W6FFiTZCo87AAWb8kflAiGq2mNMVLxGObXwtbGSGOTiubjacmfH3OJcsWTLPBpDsemZBKzmUP2veN4m4tTyzdBNo6dlSOxXdBJJDzudx5E2Ec1piIv3hGyIgGQQTGuVqU3Gd8HsZAMF6ZBK5lZBVLO2RS5viSIHA8BtZBZBr8HUVVxkUmy2L6TTVrpi0cF0bxAq2iZAU5ZBdc",
        "phone" => "+12064204783"
    ],
    [
        "name" => "Sunny Rose Spa",
        "id" => "1099941456532070",
        "access_token" => "EAAOwgUANlsIBR0LU1cKlkYM20yBkKA79qcoyyTgy0fz5ZAeEkL4TvIitgblkEii7nKiwOieYQ1aqFl3ZAQ8Enb348zZAXkEHuW8ZCAGUjj96tvqfV7W2de9A3gBgEDmwZAvHbR7WEYCXw4aYyO9eEu6fZAWdDnrDVQ9QnD3YHd2mseewsWZAALiDscxOgVk36m95tZAOLPO2nqUM1YO3z0Dqs7TNIZCwCdanXb0VThvZCDFMe3JrMt0ZAZBzfoDg",
        "phone" => "+14753075888"
    ],
    [
        "name" => "Lotus Signature Retreat",
        "id" => "1114070228449886",
        "access_token" => "EAAOwgUANlsIBR9JwhluLY4fSANgTbe6U9ZBSST1VaIijhIf9uVwE8l8SjxzqpbzOMv8eBCa2cV7wPdHyZAP6DmbY49bvdfjl5li70DFdyAnqfAlV7vitUGP5QxtXiVhicAkAxDeWZCj4WfoPBIxlNZC1SP0BFfEZCOVl8OcMt05CStjXujn8jLBYUwig2hsAYrkZB8sZCXJSaC4lGO4nPBbJ7Al0IZBucX9GUZCI5CBVfVVk6UaiasCdF8MOg",
        "phone" => "+19082299980"
    ],
    [
        "name" => "Ying 8899 Spa",
        "id" => "1042658842267916",
        "access_token" => "EAAOwgUANlsIBRxvFzS0lOwhoAGLFTZBvXrvdKvAJhcJV1JNYr9UURKxt8eFePPFt5QcmCpF8edAOdNWeQadRRH6GZCX5dZBtktJ1LjRLYF2EAMYXdWztEcpZBPV3iuoKv5t1UKqAZCHZAStTKC7mfY3wOCZCKXRmbNc8T5QHrfIjSSAPbg0aCZCRrtTemu5UK8lRbrdXnJtfVtv75bS1gnNtuYebc195vky08bfsZAWa9X6CSF5UEXZCXjGlVZC",
        "phone" => "+19453695541"
    ],
    [
        "name" => "Ture Balance Spa",
        "id" => "990869340786181",
        "access_token" => "EAAOwgUANlsIBRyvw5pM9lobLOigq2DcNgdBijU2XJBQ0E0TxZCGoXZAgh3ZC0xGlZBrT3JepWGM1EmttXZAzOzxQrZCUcIX3aNVlasM3T0TfHeimeixfz91pLbkJoZBqjvspzi251xnuFVzfHOgA5LHsZBGjUzgODNoBq6V6Y3DgiGT2U6UK7TWwkM707wT80JzXPZChpf08U4TalpjYfMZC0ojZAp2WXiBwZCGc6AgzO4jOnfD0OeCz8rqWOCPr",
        "phone" => "+16095586659"
    ],
    [
        "name" => "Mariana Lydia Kirsten",
        "id" => "1042671882265029",
        "access_token" => "EAAOwgUANlsIBRZCr2fA0tvGsDGc7pR7Put6iA8EYVzrCbEg6ZBU0ZA7DocoMb4aLy93qCxecA9xXphAUieKkcmxv1MdS2I53aBVDA4jPpAz755CcnJ7IyRxScwg1Xf1vKSKGHFhj0s20TF6W1MuislPvFCmxVyjFE3S4zAxiagDbZBvgL9BYEH7oCmkpwPFUqinyDyBuwktUxujElkNGA5LgZCYef0mSkC9iPZCemgY779ti6cyvr589Qg",
        "phone" => "+18446378116"
    ],
    [
        "name" => "Paul Leean Cutone",
        "id" => "1033260479867408",
        "access_token" => "EAAOwgUANlsIBRyhG0V164ZCqwgmJFqRRdHkxgh7soMJWjMCHFqxnixZCmr0djs2LdIeDHyNkQWZCZBJuhGDc4Ocz9n9lWLHDWl5cb2u9S6LvnzLVP5ONYXmwzMeC1uIllZAJuWeyLEUi3tyOxjBXmL9nZCfuLmFRYK14J37L41ssZAQvdNBgZApOoAZAIumdr3kEiwmI9lZAdFImQFrZC4itdu9AA3hHR5U9kAHyVzpdK9XiPNyZAYV7XpGGKW95",
        "phone" => "+18446367330"
    ],
    [
        "name" => "James Noah Joey",
        "id" => "1004751606057559",
        "access_token" => "EAAOwgUANlsIBR0EpNGi0WJaKHYAcP5MzEjSmT2nomAoMZCvtbEFgxaZCJEj3g3VHw3EmwnZA1qFsI7lDxT3Jjbq8X6HGeWk9uHZB7lFYt0oIzxRXGUIZCwZCsoVlGMIgbQ2gLvo2q8XZBV7eo16uszTxQ08cKXGd4odbE7lZA2W8rSPhS8L4cgyn9eMtZBqZC11pE2s5eTFvSfJvpT9uSPpN1qeHSfEvJqMIMWVDLv6C9OLyJko38R52pCcBhZA",
        "phone" => "+18446315272"
    ],
    [
        "name" => "Tyler Graves Brett",
        "id" => "1066346783222181",
        "access_token" => "EAAOwgUANlsIBR0NAnkyrJJU2NADiBWaL4LZBk5kmmZAcyLiYzhCBcZAvbgbLV3LMDt9AuFBWCC9CqMChKI3ZBSOZANf35Hgb5bTawGwlCpu4ZA3bOX1oXlkKc1Ewxz2cHv7nLQocGKZB3okoLt7AXJe41HtCobFkAcTppB9VDtXbPFiQbfbVBTTeZARZCFmKoFExq9ZBXAs3OZCHzekGY9WkOuL855axdkozq0XpQd96JesTc8CTtgNcvAlJtpL",
        "phone" => "+18446353312"
    ],
    [
        "name" => "Olivere Brandon Callahan",
        "id" => "1054002887793400",
        "access_token" => "EAAOwgUANlsIBR9MkFxHz8i7GDiiZBSpGOHyHFocKcKh23UbVu7GD6IOmqVpJ2tZAn1MAsjllAfitXhd1r0byRbdHo1UaiaME0Fk5Uvfl5PKkQjVcqga1BhQZBYmG6VJUGlZBWp4YD0K2QSRJq6y1ixmhHEF2x2H4fWR8wB6GiJFR3C7minMIFbbuDTlSAiKl54ExWcdDsUeyeiYAcWvWZAI8Hx0QcMhM31Y9g3T5EtCQt5Nzx6E6yj6bx",
        "phone" => "+18446366556"
    ],
    [
        "name" => "Emma DeFeo Christopher",
        "id" => "1041291302397322",
        "access_token" => "EAAOwgUANlsIBR43bCqSjzNi7ZCXkqkzTUt4P6qQnfWlq5SUGqghZB9C3nqdZBVzPlFdqvqZCrlUnZBRkuiBpPfxGJ6Fs4WkkzJMSs6ZAHfkb6OJJmuAcEVKBSm3zaIi8dlJBdcaZBcHLZBKiLRc5LwZCUqLCxML4c2JDdOG9hh0PZBKnnx7CHbLa00aHKfqQncNuUUTKRqBayL5TWGffzSPelZC7RnFZB2deXFXj252OL15ZAI0tqvLq90cZAAOFMF",
        "phone" => "+18446325974"
    ],
    [
        "name" => "Shuler Stephen McElwee",
        "id" => "1039989815861619",
        "access_token" => "EAAOwgUANlsIBR13NqoukDXitBlZC0JLVPEaMJssh44DCfKH85HvBlv4yq146i9QqpNCfxLCIZB1KJ98d9ItSOpZA2AIGmBZASVco9ZBYOBS6R5IAKohZBmHtOfvU0tVMprwZAMHwbi2IOzvX2wZAMAZBVEE6msZAvT2hE4mhmO5mtkYIJ33u2QjFZBupU5fMZAaRodxXM5RZCS16sFtmTICgBRd0JPmuN7wqdraf2qDNSSQZAx8VPJ7YuYfXpK3Ujv",
        "phone" => "+18446342302"
    ],
    [
        "name" => "Amy Isabel Annie",
        "id" => "1035657922962752",
        "access_token" => "EAAOwgUANlsIBRZBJVyodSwuClZCZCoey1Qod3ZBbsTDuup2neFTlPiH5XFPCmjZBxoylb99tZCb9I90WqVguVMrBidTybSPhtTT9Ow8QL9ysHujldfFIq08vHp0UhLflOrsuIub8T5iIxUkaWddi0MmHxjrlZCCRcRMM0lp9LnF3w3x0hZAJgs08Uxj1JRloIw0BKbPfgzX83mAjwwwm7VbOJZC29gpiZAAQPcW1IxzToQnrkZBsZB98c40LJpWN",
        "phone" => "+18446345946"
    ],
    [
        "name" => "Romero Callie Lausren",
        "id" => "1031652173361566",
        "access_token" => "EAAOwgUANlsIBR613l0coYDZAfKNHOjOaOu0kGJhjeb9a7Pb719BN4sEguZAqgM9sHOL0EMjZBapLbMWTrzMH4KbXcgGpBviZAUBOasfThIajNZAxaYuOiL415kzCPS1ayb9ZBqRXEXX87MuVPXTntivCZAEphBZCEuHkuHpFnVKvgzkmIZBAZAQpq28P5mswMsF3G0tQn0LNvIJt2rke2L3TCM1zWkQU8snbgq7Ufu2Eib7jcM0sRDLPfIaRWV",
        "phone" => "+18446373895"
    ],
    [
        "name" => "Lucky Bamboo Relaxing Station",
        "id" => "1031318916733508",
        "access_token" => "EAAOwgUANlsIBR72OPFALy1GOGjwcL8Q073ZAtMUH5Q3IL3nlRfDcNZALh5rTCmuefZCSBMegEpVZBw9EKjM9p2xllVqpJeKpTMgJJZACzJnQ59YSy4LRHQ0P9XZBZCnWkPaUfTDaRADADrQ7fZBpLLXMxyxEKC6Chh2k7m6ZCAtbk0s5r04wH34yxswNCwqzSYD9V3ZA1U5VeJhKR2h5XIi40XZBqro1FjPp8IuxPDe48tDZC8ioeZBaomOZBOh0Mq",
        "phone" => "+19708228888"
    ],
    [
        "name" => "Mayflower Spa",
        "id" => "1025769247287388",
        "access_token" => "EAAOwgUANlsIBR3MjiM6Mv1D5gnm9kDiiC8hR97o8JQFgILlSOHcTuefMEtDqfiMMEC0G282hEKQBfwlvbQuhat7bYHloiTuQ5gfqXSmmEgFOHNQQLZCf13rZAZCxupQrx8Vd4dAZCSBN12ud7SKnushTClAX5rpeydZAoM8WuKSU5GBrLfXEbli3URFCl3GOH78k3ZCSS8BWhLG70yprn1L7WDrPo8FRLc3FZCBK1pVYbhv8xumnWZAvcZBeX",
        "phone" => "+17606389999"
    ],
    [
        "name" => "White Center Massage",
        "id" => "1009881045543082",
        "access_token" => "EAAOwgUANlsIBR7nThmhnb5aOxWY7q6p7lkIxE6l7MJcxlTGDRLVIKzYtIdbzZB0LmKkZCVcSgFVXl4ZAVUl5aqJH10hPFkwZCwMSX7DQ6SHnkMU6Q2tgLDei4tTmRpZBc4sNBVeSkm7QPzlus8KB0IoGdiqLCZBe7T47ZC9mTFmXaOSbX7CHirWKQ3KdQ2O9uMTYgNkuDpWxGBZBRB4oDsnes8ja4WXitHBN7tw9E4mV5YiwiC3VaSjczxdY",
        "phone" => "+12067438371"
    ],
    [
        "name" => "Symonds Neena Bloom",
        "id" => "992418040628180",
        "access_token" => "EAAOwgUANlsIBR0RnT4yvLfUNUTvmfUZCiZChYIMZA2cVdgeH8JUZCcMjPSB0aXhMhOr7EAOPJSgytD1eJ9Ifs0vbYlbRFxmcluLl1OZC3Xl2b2sZBvdKi9aM8OHtiuqTHoq8WYwXEiMR1uOZBj9N5uaYgE8Vb5GemwfDRengATcrnqE8FvXKSX44drhRcyCRYcoNgXb29ZCSNlcRBsjs7qAGYZCjvO4ZBgZAUniG0a3ESJpdnQ72BMXZAoFngQ3Q",
        "phone" => "+18446384092"
    ],
    [
        "name" => "Corsetti Kyle Cole",
        "id" => "944730492067073",
        "access_token" => "EAAOwgUANlsIBRz7P2SSKMKPj0K0VEbN6Y0fRfd06CaHS6hHzuZBCp6ZAmaeJZAa8lvYSF2ZCwh6ZAWqMzug6vrCVkoca7ZBnFeV4KnMAuaTFcCADZB16AiB1kl8UjTkzZC3zZAWBtrh6xz3ljBdw2teVYwkFIhvafmQVufPAd53KjRbIc2jGYhlPLMg7UNlEp64J8j6BojuHg3KQ6PFZALesDOgDMumLHYfJpNb5S9s12Myw5S6krOjr2Hfxt5",
        "phone" => "+18446312293"
    ],
    [
        "name" => "Mercury Spa",
        "id" => "1067872826401680",
        "access_token" => "EAAOwgUANlsIBR09Ma5Tk562I65hIrApqBOPUV1uWDVpkHUobR0cozJBTQWVSLFxpehlwWD1fz2jZCF2j41y4nMACZB34yZAxlGPkcBq9B4GZAt0dCuCGSQwtgJhuZAgBt5XRZAQcYLT7ZAkupnMXqOepWHaYdEYD96gu24NtFEaLiJrdQ8JAu2Vo80iSFNOZAxADY0gbLNoynOqAq3ZCmAIfGwLtkcuF3FnHeANfNYFZCKCMctnSLGNKxdHJFX",
        "phone" => "+18189883188"
    ],
    [
        "name" => "Nicole Taylor Jessica",
        "id" => "1059013253956562",
        "access_token" => "EAAOwgUANlsIBRZCXZBgYk16t0mz5noLnf19BDwoVZAROqRcjZC8f8hvgjZC35y9UyszIqm3LwvtjudJQ6uhgb5UAPScBXeUcIMDXJ88LnKSSr1dMgKgrZAwuffsnOo8nw1d8gRETwRkJieMMwSqGZCO7UfRwBwHaVUYSobmahn3abnh3VSZA0wINlkYMfwL6ABESLduq0dDc1fl7gSu89ZBaOYqyEd5hnutnOFCsS0ZCkk22o8Xky2bkTpT4ly",
        "phone" => "+18446386829"
    ],
    [
        "name" => "Destiny Davis Stephanie",
        "id" => "1058953647297878",
        "access_token" => "EAAOwgUANlsIBRZCIts2OYMbJ2NhtZBfFzbZA2TE0EPISZCCw0Kiv0IAC6WLLJMzrYQWy1N5kNQ97CmUezBURN95QsyUhIJrR5A6b7rmHLFVPptmp3npteSNehdboiaxSr4VZAMo9VO3o0lnygLHY2dTfzZAnbRkiHSL7ZCgdabClX1UdcZC3OlCB9yUFoycNttQhLk9DK3T0hkhKSlUYRa8cHURsP31kZBYRdjixvIxZAjsti5XIRZBqRwE3nK7",
        "phone" => "+18446377704"
    ],
    [
        "name" => "Ruggeri Mari David",
        "id" => "1058763263979226",
        "access_token" => "EAAOwgUANlsIBR8xSndNwC17FLzP4FdG7VTorDgsUIkY1ZBnZAgXJRltZB2ZAC3E5OtLRFl1dqcUMATszNurZATaRs0m9y7nCiymf9Fl0Nvf5I9CHX1LnGjZCnT2cpFLBmZAAsRDDVfEBRaSycfM6tOOJzvqJavamzzzfvYONmFe9A8r9ZBBQg6ZAqvPliGyAKDQNfxCXlUMm3vZCRJfZCRZCGFG09DoYI0RjtyJpp4lDk05LVhkHzw9W79aZAlCeN",
        "phone" => "+18446386328"
    ],
    [
        "name" => "Darrell Devon Diaz",
        "id" => "1055872950940906",
        "access_token" => "EAAOwgUANlsIBRxWLkxQwODj9Gy5MXCZAPIoUXoHZCjLtGZArhsCsP3waYmZCZA5DRKt3xhVs8C6p1REIgybiTKC6CCgjR8dzXMIsNSEbZBXisZC4cxpOrqhYKwRxuZB3ZBugS3jy8suu2K9RtTVljjOQKo86A0K2G56mBzDXboi8EwdNUpRB0Da5KOzTsNfSAqWxZBZAXdJLHZB6t6doKQ1DhbzS2MQhTXCUXjscYCHavNFqfOePWXasvESZCB1PP",
        "phone" => "+18446311966"
    ],
    [
        "name" => "918 Massage",
        "id" => "1053354057856667",
        "access_token" => "EAAOwgUANlsIBR6arYV62cneE9MZCZAvjBxcXrGFir6Vt72LcvGKewvZCZBrEhlf0Fx6mkbq8mhkyJBWndmQW3mavh62NkCSVZBt3zYQOS9chMFZCJWYMDz4fQ4mykEYT8qGsG7TWVDLqYBKQdKLuQtrANbP1py8yER8S56o25t4JSzCh18t0EMTZCZBGpxk0r0ndq2EIqbjqEe6nUCCR6Ep1Ja8ZBhk1OTXELv4KeYCSKQZBBHdbk5r3tmZBYUu",
        "phone" => "+19186452688"
    ],
    [
        "name" => "N Massage",
        "id" => "1051220134737155",
        "access_token" => "EAAOwgUANlsIBR2cdZCuvQNVxCxg9BDaY4ZCQv7pyxZC4zVZCPBd33dwvjiA64cAzwVOhzTlvzzHWNwCprZCDBRP9j2SKj5ShaxeFTZAUbIbWN1jXJngXziXtk4pq70of0DObnxZA1T4tA1uVtuHiJlXiWrqAVLvWw5AMcXHrdsDb5IUiCTWZCEvQUwQLNS46oITExMXpW2arDPUe3DLE2EIEjOGXeCjAKo3SLmukblZCUzLfpzZCkPT0GjWHPs",
        "phone" => "+12813187044"
    ],
    [
        "name" => "Kayleigh Makayla Ellie",
        "id" => "1040885419103416",
        "access_token" => "EAAOwgUANlsIBRZC2BgH88zQisOjmNR3j6OvgiY0mz7Xih6Nc0wgYOvUTyKCtNsSNFtl6rErYl4knQ8EptsvQsRfSMeByNvePRsB8XbUmX6aE4jG8LWZAGUrMYNEBE0ZC3p4kFwaZCvCYZCqOpVYH8jZCljTQkgq2wOlNlFcP3QBfmGEmQU6gEPTtkFAZAu41CyNJkBer9pfWCkxwlzNs8hq5dpCegurnCupPkrclXErgNxZCIDllVwDP7ubC",
        "phone" => "+18446333661"
    ],
    [
        "name" => "Symonds Gino Kyle",
        "id" => "1029309753597751",
        "access_token" => "EAAOwgUANlsIBRwZCDfydGKCSJL0cxEBJI0bhGSxLnQ2RUESSXjgdb9myy0J51uAfMTpZAuSpIjm4i8g1c1sACheMDKQPyYLXnZCX3LpQDZCZAAUDROPjvQ8hIy5duTT58MZCHZAGCxED0ZBT1rBPWrii2GGENGWeoO4DwKvmHowbZAQbC6trVvV5eji1fZBuxleavR9dPWdOd4OKgXny9VT8xrieTqwYJKZBc1GPdMjhgbxZBijZCzZCSkqZBNxsO8f",
        "phone" => "+18446365015"
    ],
    [
        "name" => "Blossom Reflexology Spa",
        "id" => "1011972985339739",
        "access_token" => "EAAOwgUANlsIBR8i8c2bw1FKFoPqNg3abvp5DqdK5aTmxkLH944y9FfZBPe9S5PnIby0T2TPT0828luwsyTIelC7V59Mm9wraLMWxZAGZAVMfSSHjZBpC1LiAET6f763tc6lEEw16U6ydoQcZCmpeZAlrZCGGk9f46nYhjH5mbPxFNqLxZAFJwzKyDkOst9aAOP6PrpglAMbb7sc4Ordp3VnLdkWuuoCcpZAMN3UO63HNNIXiZAg8aRNcHSmeCA",
        "phone" => "+16785466161"
    ],
    [
        "name" => "Bobby Kyle Logan",
        "id" => "998534390014899",
        "access_token" => "EAAOwgUANlsIBR2XAK1G045B8t8zvGO9lMWPOGa96EzpuDCT72pQfUnCwf0tEW9sEuuMqDJhiivDWCDgDUUAXwTyXIRB83bXA2bGbIrqJ2zbrb3N9fmrzNRrOlB86cJ7qXnzdNEsxe7Y16xd6MtRnGmy9rIlLtHLBDQ6ZBrUUi9mp66aH7rBR08nHGSFotSYkoMxaoWd3Mr3DiKaTgluyghCZC7qXiWEsFApv2gWGXZAZAl2Uu2xPX0S0",
        "phone" => "+18446325967"
    ],
    [
        "name" => "Sean Kwiatkowski Anna",
        "id" => "996212543579973",
        "access_token" => "EAAOwgUANlsIBR93nYDtlEbGGZAGyEkKjZAZCmI9jdhk951z03GB3P3oTFCf6ZBVvRopkZBcuY5RLRwfZBxf5ZCQZAxV3ZAC5vzxeo0QBP8GPKeUDku9XORYHWJ43tlf9C105xyOdDhIjW6nRGaYdp9MQW9dwDChmSHCguyaos9WRiK2KsZBThaHPSz0lstQTvjOIdWAnhZCZCKcJuryjZBTWZAALN2ZA1UNmsKgkN6i8DggcxCxhPqVAa4OZBNfrMVS6",
        "phone" => "+18446386192"
    ],
    [
        "name" => "Villermaux Shields Lance",
        "id" => "989533660916289",
        "access_token" => "EAAOwgUANlsIBRZBGbZC1zFZANtVtgnQHqAMRPmSmNYtSgSl21IGMDo0wDJ4PxWoP22llgEu3pcSFdaPUEbysw5QsZBfZC73rnczau5sFEGN5DhY0oSXf2A5na6BuiLTZBLZBMKoeaMAlZBqtrRlZAr2MJFJlfZBNQyRXXn8dySlzZBR0ZCKDW9SeQVoAAyfOnznn2CLek1jt9aVRuMgGLHkz4ZCZBwFXGLEvMyWWcTmQlkIRAsLbbbIMC8t9ZCTEbFH",
        "phone" => "+18446366422"
    ],
    [
        "name" => "YUNXI Spa",
        "id" => "970306706176007",
        "access_token" => "EAAOwgUANlsIBR1rjYro8YBJNlZBFGf3nhhGZBVad927m2mFbEUpwuwXeKuRmoOdLkHyrnWIRr80elPCgfOwZBYseEPZBSErFljib4863ui9olztHbvexJkVfcSYa4SrhjiNuvGl7UPbXZB82hAfG2XM5f87WTXAWgLt3qZCii9oRQg1PNXZAZBDXi5BtiQ02m9EVRc3wh4z6Vc971NrXQIB9Fl3zKKm2zDti4NAZCwhouCWuKwDJ7oeIA9IJw",
        "phone" => "+14254998412"
    ],
    [
        "name" => "Paradisus Health Massage and Spa",
        "id" => "968182376389167",
        "access_token" => "EAAOwgUANlsIBR8cp6yZBt23XFN5WmJvDOMrgHurlm19jOUIZB5VG15VHGFJ6czngFzDuhVFeg59eZB0JcihKJ1p0IFI49vk2MNAYhXnHudwwbpZCzIIZBaZAFOOUCvKlu673BWigU1by8ZBxXZA2pg4oerexXbVEknFZAdCQauR2NDtYYf9erqimGZC9j1lHf4z6ytBifhxwgDJyZBzeWlNTOj9Edw2KZBFZCfVHfzFQxhW3cpzS3FjEOJlWvUwOd",
        "phone" => "+18018542238"
    ],
    [
        "name" => "Kyle Emma Ryan",
        "id" => "966615316544830",
        "access_token" => "EAAOwgUANlsIBR5LAA6oqRLreVRs8Lkski2DcCqFJ9GqBx5sFuUZBwCNBHZCDZADUP6RMJx97ZBT1s7H6NEahhogjgMIPyqzwfDgHQWhiOb35IQXRiuI9HzXTMUG6xopunK4ZCZBcZCGnLu7O3EydSXlqUMiLBDdr4RDz8A4l7QzWH7L7gbMcv69v7hplxNjtdrQvta3A4nAEdtY05Rot8wdWlYw4FZAYBwKu6UTPeOrnll69bod0fTYjdEnv",
        "phone" => "+18446313164"
    ],
    [
        "name" => "Alanna Madison Laquan",
        "id" => "946669071874203",
        "access_token" => "EAAOwgUANlsIBR6jDgmhkA8rAfAGELPNZCZBcZA2ZBX7pyQVllZAFfY1e0gLvJcSuObKqcc3vEaynz1BB3DaBARRbLxl8ABjUYahQhf8GwfXABtZBBCvZBqiMPw5JCFyTGeYSWzkT3UVBprRIKCd5xcUmV1H0FPtWd9666k63ze10MONkkO9ztiQg3y1g8bLpjMt2zvydRWlGZAKq0z7gZBnHVnymiRkcI40EwJaPbyVkF9Dzw6kDZALri1Rdo2",
        "phone" => "+18446326953"
    ],
    [
        "name" => "McKewen Claire Karma",
        "id" => "1070419199484083",
        "access_token" => "EAAOwgUANlsIBR7xZC9petPBNZAyZBiniIegEvXRZAZAxxZC0RmErj9y8lQ0ku7we6yhR29RplxZCJXgPzsUNrn1dIpNKW3t2LraSlrtS9MimuCqNIrISUhnSrtzuZCzY9dcPBnqZBVEESHffQYLjTmsEgRzy4ZCcai2WXBKsOb0tMXvb99PFvuHteZCRZBOd1znxEZBmSu0nJBXFkq2gO7p7O1ZCBtwBKHugtE1eCMKuTMgGhyTj3G5YBNyTnpwSEX",
        "phone" => "+18446361493"
    ],
    [
        "name" => "Mercury Spa",
        "id" => "1069728136215498",
        "access_token" => "EAAOwgUANlsIBR1sVDD7ASRTtBXt47cEwOD5MsJSOWGm7QkU7oCQxNAQ9vPZCakEKkdZCev0UwBm4ZAklvpUNqgUcHjZA6EkSZA78ZBVj8TxoSmODz4fUxhg6AcATS3ZCNkH5zM5rtY20AO20aC8fLLaGsAD4RPgKbW0uzra2Ibv46YxU2ZAzhhZA0Xnu4SySNfb23T8UVOjmbdeWtTEYpepTZB8BVJNJ5lllkQpnGTdgKQaXjVE1TzjK6xy1MV",
        "phone" => "+18189883188"
    ],
    [
        "name" => "Oriental Sports Massage",
        "id" => "1069336202923521",
        "access_token" => "EAAOwgUANlsIBR1TAZBfOxiX6pK6B9bH8z1XJpJhxuD8HS3iVkZAQ3QC9mYMhH7WQOHWjwDUYP12ULYzL3MNUOv38u1ogjuog9dK1WPD8rLFbivrLjZB3p6VWA50BXKSzhIFDGYvKGoz8e43vSHcK5xZCPu01VnivKdwqF224ZBz0wLlDQ34TfM3tr2uUuaU7dX1IxnRTOl8mCMitfWvS8QQk0qgMkBeBjwPAkMmDKFDVXocdKGyXyzKXB",
        "phone" => "+17015405688"
    ],
    [
        "name" => "Elizabeth Serana Carol",
        "id" => "1044561935407898",
        "access_token" => "EAAOwgUANlsIBR6bNhztkf6alqvnqE8ZCZBiWNvP9FLr6go7Vh2XmQiP3NguPRlJZBEUnWg0EZCJ6lvBZA4SGH3RtZBNXpcnWHuVXWPdM5Gy9EDZBeHWP8UwAalLZC6T5rSuH7mlKi4lLkZANIJponQTOlZCbTtzJuE1SQA3fAXcUfVgWQo7mWDfZB1jTwbggHJCmTG8MhNIH3Bh4J403y5Cual9pSmw9ihpJUtObqeVbUYr168BtLhBbGeopZCul",
        "phone" => "+18446320366"
    ],
    [
        "name" => "Browning Chinn Molloy",
        "id" => "1044046172130609",
        "access_token" => "EAAOwgUANlsIBRyWru3S6qqmYpQDmWEZBptSLVV324rau1DZAw1jK5nSYk7CcMZAtJPSCfZBIPparTtM6M7yC311vcZCcOImfUwELf0veiStHAluVIkKS3ZBjP9ev0McSTYRZBbwTkXqJb07ZAHZCFwjrACucFrdTOVpEtZAYTEPW8pIZCkvZAxtUCZBYYuww9qX83QEGf1HHECmWTmEniTPpPm3ZCbZBArlu5gAqHccwmx4eBXD1RUPOZBldm3DrViIf",
        "phone" => "+18446375106"
    ],
    [
        "name" => "Professional Massage",
        "id" => "1042875832244412",
        "access_token" => "EAAOwgUANlsIBR39TaHbQdoGmE4lRAIS8rrKgvHLJl3Y34I2JOf2p33vbNXlYmBZC0lThQSxS3WhxmEX3oVzQDiIwVCk2HmCYhLq2eMrVF7gS2Jlm3EljXmv06qZBO1ZCAYxMTrruaei7jZCjYHYzlVRvUFQ2mpI7vspoZCKHlAYLn2n2a4oJI3FsS67KKfeyT7RH7MERtzErHzDZCRo3BlmCI0VQtJyCqlCOxFuOIlMZCzp2o64V0J8XcOF",
        "phone" => "+14054651212"
    ],
    [
        "name" => "Patricia David Matos",
        "id" => "1037465369447595",
        "access_token" => "EAAOwgUANlsIBRz7X5tCRJUdshTCvg1kwoKHWZCYGAyNZCjFAjotKCR9KuA7Ylu3GYs7q5iT3ZBwH8dZCkB8tU7hTGS8HsvZBiKLXxNO6K2h9XiT9P3fNTkCuWSlmORp1SfvbmkZA6m8wOCiectVsS0UDnOIYft63d2XLa2wbwXZB0MrVZAD6xoTRUVhRIJOUr7A1NZCgDuEUpdjhTxbahoWdLSdEzaYtGV9USL6dmX1bE8ZCeeOb8VBrNilg3H",
        "phone" => "+18446329686"
    ],
    [
        "name" => "Strack Schultz Stadter",
        "id" => "1034072899790774",
        "access_token" => "EAAOwgUANlsIBR6Q75bNsWvbfIMKAV9TGw9QLdY1jsyRnpBYrIWvHeN8B0oAhEh1qdYQq3ME8P3L3AqMAtsRhYZBi8GYo7UKxRNDIKZAkIZC4gLLz4K2dO73C3z76lRCTH82FaElkTOgE8pe44ezbkPZCaVfrZCfHZAoVnLwhqQzQZCp534tR6gZA9tjVGQEbJnC2keckuKvw4LkuYGjH6LrCzV39GNPF03akuPSQD1G0q9WbOEuRvWS0pQW5",
        "phone" => "+18446307322"
    ],
    [
        "name" => "Sean Kevin Jared",
        "id" => "1027793393750658",
        "access_token" => "EAAOwgUANlsIBRyP0hniFTra5SOTBAVTOe3xZCdl6oeZAci78fJFhBZChiXnF7E6MG9FlWZAQt3ckx6FsClu296jIz0qDNWYNPpYChdADoliF7ZA2irR0OVvj7BM2GRxRUOT1134agPxkgxt0mDayMCtVaPQeQvEoEQVTTKMq2KdHjc22HPXDqbahmQF2QnvaZA78YDNeymmc80N4ZB0um3v4zHmiaZASIuqUguQEHyZBZCS2o7iqfyjEOhg8PM",
        "phone" => "+18446350654"
    ],
    [
        "name" => "Staudt Landin Lawson",
        "id" => "1023185680879523",
        "access_token" => "EAAOwgUANlsIBR21jxOd36ZBIPmuTBkz12pTIKLmnYwrfy3zzVqUZBpVQ0dML4WEoJFtJGSUtBRgHYR30KGJQY7QAGX5kPRtb8jqnUiFgZCi6ZB24cAuWLyATQ7gSzRhrJLDQZBuNyoX4ZAmaqpVhxZBjC6ZB6rsub7nZA429zZBI1RBAodnJhZBYnyBKZCrhqrm1M0YUsLwhEFhD0UiETbM0ylYLG7wafi9wALBnk07blrZAQHgDdfiSIHlnwUGbO",
        "phone" => "+18446341122"
    ],
    [
        "name" => "Lucey Helen KathLeeann",
        "id" => "1016156358251212",
        "access_token" => "EAAOwgUANlsIBRZCIinZAjTzjw0D9E9pi5BcIWXDYTmbuU1cZBp9KoehKUP6sXnS8RoV5qZBzV0ZBjZA2ZAltfHnXGVLzMJhulTKWi9FXG243LnomAz7NZCrTuhvwzk6qiFnm3bwaiAbWcs8oKqZC1RBuqpvnq5IpgA5QmmSlBCc6ZBmqtLyFazGf9zUSZCDnBDYCxAs2t5abxlxHkpX5AsZCE9YbXBQUXZCIZCRsruhrsLSUF9PvtUVG0KPpIChE92",
        "phone" => "+18446316528"
    ],
    [
        "name" => "Dougherty Lynch Buchanan",
        "id" => "1006646502535740",
        "access_token" => "EAAOwgUANlsIBRz5ZBVoSAZC0xPOweyzMsJgmWL3wcDAFyhWmS7EmqgB6d8mZBHu8qguMnwD2BBK51uMiqcIwRmhyjh3K3jwoynELZARjcZAh5zS0iWusBZAgsgZBO1iKAlJkUMMPKpSvGvdAP9tukfphopNaRZBfseZAbXE8zKS634fzEKGT4xixM8y2QTB49usya6XZChogwORiujZAzwE5gZBAzkFNob0iCoWpMziKf96abHlES5PKmaDyFzVt",
        "phone" => "+18446334401"
    ],
    [
        "name" => "Kennedy McGee Duffy",
        "id" => "1005503885981789",
        "access_token" => "EAAOwgUANlsIBR4yZCqjZC1FKliHTFP4E5zx9mqUm2ZBBhT1safVgcCp6uWnUvquNcgHHq5xSuPH2dpXPztBZCSdVdfm9oxNf1qiTo8p5qc0GXixXuOgFp7wCMnYUg6WjOHQnd7sLOcSc9ezZCLM3IU1IP88FpBCrXt2PsLPNPf4xuQ5UX2dXq5bvNkowHOIzN5AKqZAOJ2vJNVfhttgrG5IkjMFUYE1BnKMn1RITFSxYRfKpUvwe2LMmFW",
        "phone" => "+18446337604"
    ],
    [
        "name" => "Woodacre Roni Donnelly",
        "id" => "1002057949663460",
        "access_token" => "EAAOwgUANlsIBRZBh7nx8FqISigkm1i6EYXgCLWWX6nY7SZAuTuZAEvZAbGTvs4ADpLG85RYY4m6ZAWzbJXQPB4SeoU7aVdw1XIL53HEvkE9wdQM7pD6bAlejHBfxZCXZBWsFInRCyUZA1Ee41iKoL1GkqiTQjezjFAD2uXw7v5pN2WJWbjUQ99OJ7PZBqBMz6Jfqc7ZALW1d5lIDIJ3MxXtUKGl3ZBzOOzStQTpeaiZAoKusI0HcTv7gvtlVql4G",
        "phone" => "+18446322876"
    ],
    [
        "name" => "The One Massage & SPA",
        "id" => "990333440836755",
        "access_token" => "EAAOwgUANlsIBR9NKSiHpXQeySPTSscJJHFgqYl4yZAntSYisnXqA6g1eZBEb8Ks1aJWImDlA3NUr2PB1b1RQ7LVFXYJBn4WcZCLps6EQhOB9KRd64ZBo4sJ2VZA3e8MgXmLpyNYGK6R9vPOMhmM6b5aLZCUmQOXzEtW6U3JwMWqdykQZCvZCxLThfNtaJxZAEs8lXPWFadOSeRvis2q9szn8g9gyxWiFuoaHmLVWFCY5tC6sUsVxHUcRhWZBeA",
        "phone" => "+13059901888"
    ],
    [
        "name" => "Rickey Love Kelsey",
        "id" => "978685682001665",
        "access_token" => "EAAOwgUANlsIBR6j79pkt43WrbeZCpIi9jpnUH5yszfQ5j9TpaWcEqS4cYrZB0soJ9BOydOSckBjoKYvufzTaRfjTaVkjk8YGJPN1A6FimLlXsll5YDpZAGQB95uf3H13JLZA90ZABeGietPcebufvKflVlNwnZB248JqSMRFRn8P7fAhqZAnev0P5V8DF9sQwrSiiPy8XXDTTTZBvseWhCRteei8SXmF0UHOaJXYmebBocrq28VPZBJClnfmf",
        "phone" => "+18446317885"
    ],
    [
        "name" => "Health Massage Spa",
        "id" => "964904783381790",
        "access_token" => "EAAOwgUANlsIBR0v3PZAN1qqLGBhINRZBMdJNwqfZCDxZAwdzKg3H0niYesaDlZAojPwSjabKIOtkZBBdJ0SzT17vN9Go5ZBkBSRUJkBngDNkmx2hzSZCato24ZCDV9EKA320kfCqVpSxZA3elgYOq61ZA8ubR30ZADIuZBEZBasCVEmzlRcu10VUkwbTsILZBXTYeawiyuZBZCcpCxFpnHNQTlR1wY6uZB0fqYxjJszL9x3f5UbD9IfJZCDw9VNlIJml9x0",
        "phone" => "+13602246143"
    ],
    [
        "name" => "Vice Jeremy Shortlidge",
        "id" => "957147704158271",
        "access_token" => "EAAOwgUANlsIBRZCeH2iUU2oaZAh57tzxBwAD3Gk2eW2S5FZCdCp7rqmwLAGytzqS1YUG8SXpS1HWW23JkydmQaVo3dI4KZBjwJkexyOgq17rJgMuqx9xLPZApG0ZBMaX82l0LHRH9xIucDJ7Y1ZAZA72ySlbgVtM67XddMc6hsMhG41ZB10a2ZCsaVhtSRahk8C8HfhICjiC0a9tXUyfRyI4w73KnZAiFL2xkxmSB8ZAiTgE7eIkkmHgsfNYNZBug",
        "phone" => "+18446331350"
    ],
    [
        "name" => "Bishop-Ryan Mcgonigle Johnston",
        "id" => "942280358979742",
        "access_token" => "EAAOwgUANlsIBR9qqCZAgeOgT9NUSf3HPg7XVVEkkUdDeMXooJp9BgO7jkd0M2EO1G6lp1wboSNcszRJiHJnIz3aGB7qAemZC5V6T8QtEi7N9atjZAGw7wEAWvUoerjht702sJz32n24LYZCt74ngfMuoDn0giAdGWgEkOHUisaRoMZCuzNhsPYs5jvxtg62GAij1NiurUKXbd0r7IW5fzOSZCWQzxPZCWZAo4s5dmFgJu3bx4VuJaZARhBib3",
        "phone" => "+18446344779"
    ],
    [
        "name" => "Relax Spa",
        "id" => "747816511757776",
        "access_token" => "EAAOwgUANlsIBR3Xbm3KuQh68UWuKdZAAyNMK4rWzb0xZB5ficL9uD11hhafx9GwmqXcnvJQ4I9cUy2oGMoKu78wuPAgmEejZCb6ZAM1riifOp2ZAPOShV98lzTQatYOVgG8TpAQRdU4qnzmHx2cwj0uPOxVW4fVZCiA17WaXakd6VBhljVPjlVEh24lL6tgPIFZCT6WZClEHiA3kobUkhgCxSARy6txZAWge7pPFiLpZAXhXsAOREAL3JrgiSs",
        "phone" => "+19453010862"
    ],
    [
        "name" => "Diamond Spa NC",
        "id" => "848931404962943",
        "access_token" => "EAAOwgUANlsIBR5KOIOEKVK52uIj8yfcDNiABzLjQu1NReINLUCI2VvqxnOIxIQL9u8sKe9tNeqgArC8lOcu8rOPbrMj6HjxBbys4HDtoFBlq20LZBt5ruX5y1KZCe2WBLeWT6lsRrHiZBFuC3LEgFWYJCJKPC1ZCgv0wemVwTVr6HjzwUVnMbI0E9lXNr70M3S1oYXjKhV4s59PEdWXOMvOQq5J9PFtaF8oEJoOpsDJhpxNgZBnfyF4Lw",
        "phone" => "+19843900795"
    ],
    [
        "name" => "Moon Spa",
        "id" => "774392729098121",
        "access_token" => "EAAOwgUANlsIBR9IpW1izZB11OcFqPbEnzJZAtFlWzHq70axmjWPdDXtMYu9xAMgoa7JLJTkNhAgrR3dSJgaKfYbfypfoPGHLcM6bOWALJghnZCFaOVZA68LZAAkkQueBB8byr6LudTwsIOCJ9HOTm7zICZADB1Y8aGLSXQPmOmW2xZCdeGZAUgXttaDaQCix0Cog0xTqC5Ci8iirZBrgKBtZCpNaFYEJSr8xsKMRYEEc8hRFzM87rytARdrZAir",
        "phone" => "+19299998978"
    ],
    [
        "name" => "Diamond SPA",
        "id" => "847563935102408",
        "access_token" => "EAAOwgUANlsIBR4xUs7lzj6J83nfisFMlPz9VwqrHAOz1WHZBUPAXxVTE6JZC7MOpkyeq7w4RIaUi0nZBeY3lOZCGdaCkSewTFjAaFpZCPQlBe6DUDFjLcCidaxPrBbjeOPplZCLQBXv1SSuYac8ZAuCOP8ZBR1bj8T8ZCXxLSHGyzKphweHL5k003r1KFm1uv3nAmYBY5qZCAldOLPfO73sLDkhpHkVcorV7tKwG3Eqa2g8HjWvfYx1hLliuCQ",
        "phone" => "+12702230205"
    ],
    [
        "name" => "Elmwood Tranquility Massage SPA",
        "id" => "806587219205520",
        "access_token" => "EAAOwgUANlsIBR2KkgSO1WtcPXE2yAo8aZAsHiGdMSO0eaa0NDTL21fnxpnnqXjuHOUZAe1i6E9kkeVnxtq851oGXfzX4NoCqZAkXHL0ie3zjGG0gArbhf94XbmlkFIV9bSs6lmn5ZBJeWkPO3zEcFAKr48HRCi948yRuRHTboiW3uQwYOZB8VDGxd31fwzFraZAWICKUdiNCLTTQfwE4PsOuhLiYF3v3cPwSeAb5fqNhPIAadP2XLi6A7a",
        "phone" => "+17084359494"
    ],
    [
        "name" => "Chesnut Massage",
        "id" => "761862033684661",
        "access_token" => "EAAOwgUANlsIBRxVqbDB3WWdoixFpRYAX0ZBw2IZBedMQ5drtpfxsSChKKK8r1iXQvLQ6m83oGYL4b43BieZBiA6XY3PA9uL8ifI9NhC23JFirvGOUpOziGbdQXLvGWnRl6z1wmXxKFlHBKbd7wiNZAJdUjZAlxFGYDCv5AYrLe1YWnTGJGT2Bd3mJclNQ1vVR7MDnHkMZB560eL6pYv8bjGGQH6rx7n4jZCQDCwh5l5jve695kHiBDO37gh",
        "phone" => "+18565976847"
    ],
    [
        "name" => "New star spa",
        "id" => "738073562732235",
        "access_token" => "EAAOwgUANlsIBRxjjyXPk3HZBqp4x2PWr5kKUTNNz0IieosHvBA4Wutp4FWqCeGMrmBZCQFtCgbzFIrYCJdLNNLZCnLsKF7RjfdePaDlLr5aq4rqzyeHCzoombycqVo2z49P3Skowsw4ZA3QcgoUXBasdGmyTUHc9WzfpYo8C04VBlZCDDZAUvN0xY3xcqHzNlliRfcZBtbcw5gjNvd8zr6eC1SYQwBoGJBjmvLCvWxockpqsUbeXKhUz7vq",
        "phone" => "+12678256666"
    ],
    [
        "name" => "Brisa Spa",
        "id" => "832557893270398",
        "access_token" => "EAAOwgUANlsIBR1Rk6pdOAm5xc5SxIV82hj7Qg7WhZAPYoZBL6I1ONkqjpuLxMg74dZBq1jwIvta79QclUDFBjYSH7EOWUeiwBJ7ZCB6fm4g80yKPZAyyeTNKcHyqDdwm4Op0LirwhRBQ7lKo4jv5AJsKj2dPtOtI5M9FZCskZANHp95ZAcGtcZB3zhFACsreeHJNBFEPJ09tBeY1LSuhZAqfsZCQ4NW6CVq4ivF2RIiZBAnM1f5svvJLBKYf4RhT",
        "phone" => "+14252973317"
    ],
    [
        "name" => "YY Beauty Spa",
        "id" => "754882561049785",
        "access_token" => "EAAOwgUANlsIBR6XfZBNSHLKlb4dusB0tfhewcDZAImrRiA62ZBtaZCoE2kXCSQPTFX9cGEor8eok4x4wcK6Tphr37CM5zMqx05nNlJPLuQ5812q42jNZBiTuQSx0PZCZB7cjsIckd41vn6h7REVGa59kaq3XHG9dbnKbcKQZBxT2KwPzrZBa0r9SPhaXMlPwv6eZCK7yrY7i41bI0ZBdef5KfOolg6fV112lAWwUqY2ztmzC0SZCK9vnHBsuhENd",
        "phone" => "+12066591402"
    ],
    [
        "name" => "Tokyo Massage Studio",
        "id" => "788992887639412",
        "access_token" => "EAAOwgUANlsIBRZBHdfnyxrEFYpyxDeXkFqfknVC7zE3ZCP9RNmUaPen1hpqKVT0bxh0WGrWW9jya71jnfx2M8MPaSbmOeAJmlU7RWYiOlxTav7q5eSKdb942SD05Docv88k4swLtqwdvfAuQC0annwq632qzAE8y0vf4rsexpajZAZCrDTO4vvWuLroEV5QbDz4AZClP1Nx7jA62qwGnnf9ZBxvonXRlpRz82tqHYxOVh7mnLZCyJlQWXao",
        "phone" => "+14752975288"
    ],
    [
        "name" => "Sunshine Massage",
        "id" => "847962245061553",
        "access_token" => "EAAOwgUANlsIBR0GrkeJbKrReMdkpsbNDgJrjWWnl4MubMXwpcPKVlZBysnm3T9TidLFlXA5S0fu1qL35kVeDRIu6KP5sOi40QO7dok5VZCOjmSRoAAHmi4GW7F2ndzs0p5lRBZChd2RI1bE6ZBUrKCHVOOWT016ZBTtzdk59vrhe8vrRBm3czuVTgNW4SMld7QXIidgDiWZAYRpZCgqTzfNRTxF8k8O3TyrRsgarMlGuZCF4ZAVnZA0Yc319h2",
        "phone" => "+13163700326"
    ],
    [
        "name" => "OV Spa",
        "id" => "797965780067376",
        "access_token" => "EAAOwgUANlsIBR9MoOqBSnXhqwqpcgFTuF6hBTxf6x5t3FuHjlWZBIZAp8PZCnr8zNFMqYq2fTKV4yNEHGMMAZA90vEe67VGil7SSsc6vDwHbgihxYYsBwiOVGmd8sruYGO79vHhc2fZAPdhiC1fLn5t782FIVQ24d3udtJjZAZBMpH6zk4XQhzQEzWhJJ0AAoQjmKODnm9TysvbskV0ZCBUJQEvgvvgPZCZCR3ZALWOBpCx0cNZBRGzzYVy3ZC0Wt",
        "phone" => "+15204475711"
    ],
    [
        "name" => "Blissful Massage",
        "id" => "808083882386794",
        "access_token" => "EAAOwgUANlsIBR00Skg3dUhA2A3y6p5K0YbgB66ZCr7Ft4TB7Knu2ghGQxPol0FKVw6yNZBLEgEt4hleMR69hNzaKNEWq8u73LbvOz93qtByZBZANZACBFwZC4NdbS4OQ6oTSWeraRvoDwQMFH5azdofzDFVwiZBTbSOqkSsspXfeviEagRENuusSJWlEjGGtwGjzw1M1s1xiSph7IB2bYgOY8UFsCmZBEeSeO4GllQey19FMPMz9wbhZBxRb4",
        "phone" => "+15809192828"
    ],
    [
        "name" => "Sun  massage&spa",
        "id" => "711573485383969",
        "access_token" => "EAAOwgUANlsIBR3nBVtLZCBjcHfZBBlRq3fA6yrAVqrlMGhRwCdzwq1CTtZAv4h1uGNPwVcwl1Kcf95qdb2AbCNVgUhvjN9vxXkt2Gro4xFkFP7I8plfxjBNAQF8PvrIhKZBrZAUYuJjGBsLTvU68IZCVO3fHk1HIZAVtypfSOZB3JldI3IL6zdwtFBqGQzxFoXmpwij3bNOx47N8ZB33M7qjiKpAZCBbJCGWEfXOvWyZBZCEoZCL96M5tCL91rEqD",
        "phone" => "+16899108889"
    ],
    [
        "name" => "Good massage",
        "id" => "653352261205703",
        "access_token" => "EAAOwgUANlsIBR5hzpFGoQfcr1YyPUtFSPi9fjGOKOWpM9QU1BgTdYwGtjgyhruhZCfZABKfR0DbajpFZCZBVNb9eQmZAZBBY6aO2TBvkhVn1uMi9kbYIw4Ju1ZBrkoRNlxmug0OoB3ctciQfFK3s6aTj2cnt9yAAfSg1USVzVnWN7AVxtlQIDQXuYjk77uLn8edaVVKZBqWiCXRWPYmTfPohZBO1QHWdR3HmH9aSZAUR62BhQVSSWHoGxaKRjz",
        "phone" => "+12066369596"
    ],
    [
        "name" => "OChi Relax",
        "id" => "694776163723088",
        "access_token" => "EAAOwgUANlsIBR5Tsi6WMF1E094VpiyJlQE6rxMbHZCQ762DbCIKRPPvSFUqvCrwAcdhOeYYehAeonxK6OANPSBDbxAaXgWyH6jOyKhY30ZAFMoe21XZCc5ZCMD8sxUEXVzDQUQLSzdb6Vi06bhY5ZBZB1ci2zt4lTdcX1egq0pCAeMxAg73Q2TzmvnTDnJ6dHGrmmXa5Pl2sjl0jr5R1tWDtwyhSwFYQttyGCpZB7I5PAr3mbD6ZBT85TB5n",
        "phone" => "+16262032953"
    ],
    [
        "name" => "No1justrelax",
        "id" => "703489129518339",
        "access_token" => "EAAOwgUANlsIBRZCo4DwFZCO1zZAL5ZARUaAZA6aHnq1FJUbsIcTIUvW5Yrp40mh986w690kLz50OFkEOJluomXGoKFugWshopjuMZCGJMsD95nVH36MtdZAq4uJtvRo6oMoZCMoTBCfZAtjgjq3BuxCruPyWMfBAZBaCyDpneo553UGDjCSxX9d44kehnDGZAZAShSxuqlUInX5xc3iLgYmkAyqlz3GEK5DZCAOR8Yyv6EDg1ho7JoTagZCp7ivvxZC",
        "phone" => "+16233770136"
    ],
    [
        "name" => "ROSE DAY SPA",
        "id" => "680943568444151",
        "access_token" => "EAAOwgUANlsIBR5VsLlZBpRyOVpAeGVW0uSvhCRerdoKXPcZAWvXusHpi80TtWfi8cJg6OWapaYMA5OJjFlhYEeB9ZAHil9KSqcZB7RXpU7LKPLStrKAx31lopQnh4HqT8jEphWEPGW3W2N70h8RZCDAdNFNtmmicZBXqDZB24p9baaTs1wPIdtolF5y38zKbCB3oqsbjZBLQcbricKs2lKAvnadWJFxkFikd804ALhAqxXFRn7KGoS8iAabV",
        "phone" => "+15416370553"
    ],
    [
        "name" => "Therapeutic Massage Elmwood Park",
        "id" => "655140737686276",
        "access_token" => "EAAOwgUANlsIBRzbWrS1MZBjDmsXSH8xpel6XulTdKO2ug8WB4LZAVo9ZC8AfcZCGJ3UNweMM8NzrNCE0EDceMj1ZBF4aFSopde4ttlgRGyZAIRZBZAyh6q80KJkNREpbaXU1WSe8xmgxdo978EkQ7jDIwZADjQ2EjPIn0OTgjxQ1kdALJNT9kQL3CjYKtm4IO5OOmZCLEFVNm777NHqfuKLD0Umy7OoXXxo00AV0ls7L7TqXwOicY734mw5hfQ",
        "phone" => "+17732635636"
    ],
    [
        "name" => "Unique Thai Massage",
        "id" => "635449362988549",
        "access_token" => "EAAOwgUANlsIBRZCl4HLXZBIWZA7T4qOtyrUi4UmJZBZBfxov4MPTLC4a4PkSJEYnGA9BW3cXXOwitve6cSzsM0XkJiq7A3WqCYLlvvhbyBm9zJGONYXOiI2kVVETwfm16WVkJdkTFIgrKf0LVT37FGCOvcOdRxHJAduGkZCYfL7lUbHNDkBQQCFmOqZCtUm4wrLGBNCR2GhBtoBuaPSaGVfZCtTr3eiuTb1zZC0GzfWaf8gZBjIBw2K05yWVpL",
        "phone" => "+13372921893"
    ],
    [
        "name" => "88 reflexology massage",
        "id" => "590889224117667",
        "access_token" => "EAAOwgUANlsIBRwZCh14oczdVYbp9m11OWVRAQCo9jEK0YnppltqCYAZBM0eGPLnR2L0R4gYctrF7bIGWUlnxXZA7hd7Q6FbsfI3xMzL9s1vGdg1brISxZCk3slMMjv8v9RxsTPbhZAPPMZBCxsSES6Nz7jwET3kEWZBZCZCqc31CZCzFTOI6XcgopthZAmSSFodZC5kNVFc71QJSJUrlniB2KnvArvl57hCyUTO8gNV5LYZAByVd4UDKZAZCcYrf4qr",
        "phone" => "+13374295161"
    ],
    [
        "name" => "East West Massage",
        "id" => "621550931049548",
        "access_token" => "EAAOwgUANlsIBR4J3ayUZBThGJ3hcZCT7RBnOl6BwpePZC5FZBlxMJVZBxG3cn1eBJB0YsfENp7G6NTZArsr9BfH7b29r9EKpt8sBUYEZAocgycv7rafZBLk09Inj9qYSaGF667hXJPHVuPlZC8AYUuSfS1koCn3OTem4uuu54ZCVBDpSgOgKm8oQdFK8QFmnb01uWZA5BcgPT7aOQrpuuSwpeWUxayIufbgcao4vZCSZBLnH6B9U7NgvFSXraVA1V",
        "phone" => "+13603391326"
    ],
    [
        "name" => "Flower Massage",
        "id" => "680259218500759",
        "access_token" => "EAAOwgUANlsIBR6UaC4OcDUbGUMjX21tEVZAyEsS9RxlIsZCHJ4CAS2R7ucIceAVnPkuZARDLU5I6x9F5J0ZCVZA9UgevzYOdgqvWikHTunZBLTlEayJdQE91bTWZAVrpSssoc8ZAGYcXQfA8yikU7xSJc4JQj6bJMAlAVfbSdZAPFZBMgKjBLt39WZAIR0nqRC2D3iQ91y1YsRZC4a2UUaQRsKWO40WGVA8H1xZA38ck84qZBwGQJYH80KS4DJSj17",
        "phone" => "+13606740632"
    ],
    [
        "name" => "Health Vitality Massage",
        "id" => "662453543613830",
        "access_token" => "EAAOwgUANlsIBRZBGQFvzMnSqpkHqYUsKvfluot0NvGwbe9HZBSnLzt4nvBesiH01oX33Ah6ZBOftZCDKPG1ck2EQl9lWzvDDzLkmZAvpqgQshIaqUsP6GIZCe0Ka4E90oPWgPH4yJibOWVUqQToWjvm8ocOogcfMZBjJy0ij3mFrXswMtxZAF77Snl8ExMpdZBAQ3b4sgak3zKxhepm2ruXqvMB5cMi69WII7v4yx4yuP58wrDN3K04lWZBl7ZA",
        "phone" => "+13165181484"
    ],
    [
        "name" => "Massajoy",
        "id" => "666902203164836",
        "access_token" => "EAAOwgUANlsIBR5EgsmLGbh25e2Vakfy7FTjZAHPvH8NzwZAafMmgw5VpRFsbnhv05uXh0LZBZAZAj7JooJ6vKVBvX2oCZApEY3ueDA2me7I7nZCIRhK89KZCgwnDcxqVmsiZCC27VLnzx3JICQ4QO9Jx4M1vXmEaYA89gtluaYCWvY9cD2ajIsQ6EOk0VuZBTZBvLkx9ZBXIaGMkz9hn5tlCBGuIjISl8OF9oirZAS1Iaa2T7pRmlLAnEQv4ZBZANrY",
        "phone" => "+19299205361"
    ],
    [
        "name" => "Claming Spa",
        "id" => "583309261539583",
        "access_token" => "EAAOwgUANlsIBR9WVcCAZCvUJCebdVmS4csYVZAFYWfdnNemBfT5jm8aJK5NVXDmGB86yS2fynsEszEUJgVHQfBS4XGsXhmu6mm4ZA3xb7seJsLNZBXsdQAuE6L7kEgHazKb0yO20lgQUtaZCILb9rrarVtRZC3WNFJrpcZAP3NNy6mSZClKieAnkZCsim0y7Ldi5ZAz0PStpZAvW46wxCeHDwS2Eyr7TgSE7ZBtvnAaSDKq0rtZAjNvZCKfLcAkraH",
        "phone" => "+19148146666"
    ],
    [
        "name" => "Nine Spa",
        "id" => "598848796642745",
        "access_token" => "EAAOwgUANlsIBR1MzWJmhMacLon7fZB6LLw2L3bUEyj1Azya1U9FcJOgXEIqPEsUeLqqAbzTKJywcVs9eP4104NYZBPQLZBOZBqliBGRNMeRRAl3WEpVbBRTSDkR2ftjoxBnZB2pxTbMZCEd2SYa6uP7kJmZA0EKsC1hlLbee7xE4G6jnF9n3ltHNp1cZC1ZCZAddvvozE6IuhunLjqSQblpEOb5Gk0B2zZBbvKJr8YRMXeuT9cV9RJZAEl3B6X2c",
        "phone" => "+15053033072"
    ],
    [
        "name" => "Asian Twins Foot Massage Center",
        "id" => "569807336221153",
        "access_token" => "EAAOwgUANlsIBRZCeXIZBJ3nXdILrzhfPHwZAUPhyqjMiBXujFYmXOvQZAiheGPHZCLKZCZAeDE4N8XL2FJsut3SNHSW3rNDrhmeCnDPzGlYkN7xfBRlJjWYg3A7NRUZCcEEns1hYFZCdQZAFyxG8suOopC6wZBsTzrI5I7A4GlVJrLVrxivELhOtgzl0JisndQQ9F2BZAcH0X9lYVJS0kUbwBjdpFGQilZACYWnMqVho2bZBMPAeiEROfwMMssdAvV",
        "phone" => "+18586892856"
    ],
    [
        "name" => "Health Body Works",
        "id" => "545894935281924",
        "access_token" => "EAAOwgUANlsIBR0sM62udbwGwyZAkndVG2PIpMqqMxkXaDQZBqbvZCIHMoCOkn73MG0c4mFx7ApHeyZAr23eHJ1qGJuDn6kS4aW1mZBw1d1u1ZBWlNUrtmusXkGcWW3JRGtoNtok5ZCqp8ydCFbLhAoIL8vGItcOccYiQ1muEtvJHTWVZCamIZCH8nLiNFMqdlBJKoGsSqxZBPFlonaqMHcD5cLowVJfX0JYcneE68aJk3u3ohvMUD9gR4fFeZBh",
        "phone" => "+15088323588"
    ],
    [
        "name" => "XinXin Massage",
        "id" => "568103436388785",
        "access_token" => "EAAOwgUANlsIBRzjRQQgb2BozEXdS54qkB9Ji6x2PM5VucRlQBHQVrdK3hl55z6vZA6fiwAq8tHo1ezFYnpYEXPaHvNIIKR7lMD5TRDjGKohirkQnZBXJK11r126yhDmyratstFZCZCb3jBlGv07iZCZCAIasIIs8jV0NlZAZAA014qEdLaL7yMaCWi4lgovPeRsssnxEFMemzazhvfdZAylJQmpQjMBQcruVPEpWDAwxG1kMi3DbZAV9wlHTfv",
        "phone" => "+12062508778"
    ],
    [
        "name" => "VAP Foot Spa",
        "id" => "504879882719157",
        "access_token" => "EAAOwgUANlsIBR2y7czWdiYsNxg23rOh7KAF8mFBDZCZCKjY6FSZBp5Bm7vjWGwpUTGV2nuBt3bJDw4kAWilOWA4fj4R6zz4Fig6OII9aBt25peJgqcZCupvyi7kL0dDAFkxNmYPeHMAZBHrHkqvTujE1NDYcMVCxtjAPHHMvLlnh81WdGZAll9RMYZAc6chUfxP7SnEwA8OM7FxSAwUnGqGO574hHxjd08yjvQ5K0a7zdM0A4fU3WlZC1Hab",
        "phone" => "+13178280746"
    ],
    [
        "name" => "The Massage Shop",
        "id" => "597034650150763",
        "access_token" => "EAAOwgUANlsIBR1NcHVNNQFrQiTNyya3wpn9wmnvCxAsFlV0ijDljXg06mB2tPkbLgaVKKbEz4pQL3ABtQidcMFKM61nEBt9xFfZAxK0tZAWl6QY0vrGATFGZC9ELhVUZAMVs6v2Qz8YNOLPPJWXQplzjUQKNZCA5pfKZC5ETZA4PBd5QpNj4EEqynLuRrIZCLi4OO2FbKbRFiM8m7JrZAtICnyGYv5ZBlPTBBj5K2a7usSQisk7Su6mwxE8Oql",
        "phone" => "+17754401060"
    ],
    [
        "name" => "Queen Spa",
        "id" => "605858169267723",
        "access_token" => "EAAOwgUANlsIBR7iWaNvbSrpth0xNx85ZB0ZC9covWCL02LDqgRX3sl7YZCo00juDoqpR0rKZAdvfWAZBQ8iJ0txk47epJ7R3QdXnCgJhue4KM8KMSSA0DYsdJhu1K57mhOO1hICLRTIPIhnNZBb1lI3SAnX88I18wVd9ADz8oU2Wvk1EVoWm1qermBsGg2dFFPqV6JN36Ly1Jymn4BTPhgFdRwe1o4EoDxB8l3uS3mfYcwJU9n8AkMf2FH",
        "phone" => "+12066440157"
    ],
    [
        "name" => "Golden Delight Spa",
        "id" => "606592739194648",
        "access_token" => "EAAOwgUANlsIBRxoUWGHFZC8uk7cIUKGmwtCIFO1B9Lzsdw2aP6E5OjgyZC3jbkpkOx1j5qlxf0s9spHrWk5cR2lY7tsGpkMClbTfZBkB9EXR09pkvIg67v38X0P0CBRb5zMaLyU5ukZAu2SovfeTUr5gn1k8TeiNZAxMaCfAGu3yVcctTKlR5dDnWC4AauL81kb9gxfmdaFQAZB1jrDkJ09IZCXOS2lngbB7vUqtV61ARrGTZAhxB8rPNvFV",
        "phone" => "+16463294086"
    ],
    [
        "name" => "Xiang He Spa",
        "id" => "585676674623372",
        "access_token" => "EAAOwgUANlsIBR7FyzB1AXZAq2psqUpbtlVhL0mRZBAY1aMTBAjVN3rqcwLLs8MT9WrEI38yJZBIPJywqdBYGu44gPL2gsy1cD0gpfFXerj3LFjbICDe0Hwqs7grE6IAbsVfh4rXu29hFhGGxASO8IUtiOVg2Wf8ZAIiLZCcdgqlPzZCaN5PaIffD4QhiI8F13aM1URbtCGQrVIxACcTuDdjKFqKZCUFiyZBY0W7rQubX7zhtnk4uFAkw7uNb",
        "phone" => "+19292648185"
    ],
    [
        "name" => "Lucky Health Spa",
        "id" => "471322836073660",
        "access_token" => "EAAOwgUANlsIBR6zVRUjICnOUPM2m83DJPDTrgXPRIRpqeVjMoTW6j1mHOwPZBnShH4eZCRvNTbQEMenO8CyUILFAdBn74fA6k4TEF0JB4lFs8Vm7Aoxsu3Elq5QZAYe24ZB5QdBtG4Spj5jfyiMNkPe5v1e8EQMmy43E0gtZBpiPnauVmEYSKaW8PR2g9Y9dm1wfbfHNohuEPtbP3gETgZBGOkLZAqnyUE7L1HtZC36IQgzpcwjeEbDHz14S",
        "phone" => "+15089626899"
    ],
    [
        "name" => "MelodR Spa",
        "id" => "491058127427886",
        "access_token" => "EAAOwgUANlsIBRxtvhUaoXDGZBAZAZCra8oST53T1LlultJcKAZAuetKB5I40LxzJwz9yXUp0ka4Eztijqtxtib5LhNNdMOPaEMSaGDqJLSOaqDjMFWh9lZCqoeFsuji2jAlcKT6KZCle9Lm06vjeBgOYDrnj7qjXy21pKkmu8IcTZAXR7Lm0Xd7xtyGvFCR1uvnRBAUhHCOv3K8bUFFHTklJlvzNZCycB0gBbFKqOHIFAjWhkoa4tqAigDXR",
        "phone" => "+13476549697"
    ],
    [
        "name" => "Hitomi Japanese Spa PA",
        "id" => "522351150956096",
        "access_token" => "EAAOwgUANlsIBRwNjLlyAGvX3Lm7ripEQgmnvwsmQUptZB2t2ZAqEsLWOBVXU46YQAPL9S9w8leSSAqN292ayCKr89gxGcztNZAFIZCqN9QZA9lgiPnRc0by117MNQIkQQ16HmlTah0okIbscES4ZBw2Jyv6rUz7kFTbjw6vLXW5vo1PZBpHYzdWzNbzK3Yk35vwG2047Y30tRPp54eYqBoZB3yRiMVDRB9UpuD7SOEwQNBJLcXY9FmP6l9IK",
        "phone" => "+14846859886"
    ],
    [
        "name" => "Lollipop Massage Spa",
        "id" => "452768817928301",
        "access_token" => "EAAOwgUANlsIBR5RXHETkZAYZCvLiY3CiriCoR8mjFI5X9GKE1zjXLG1jUmjnpQ69LcAHGycwZAm1GohPQvSzUH4mB4KToQSzBSxNAfD92nbVgWQVLTWoYxLm1HagCj6UbHpva8l3K4lFgbxfT2amxz8RGmI5hAbHe2K2FBcxiZCZCXU3rAJjnm1DkyNpMahVVAj6lBAxhGZA8Nyr5OKm52jNnwdAgpOKhjCgk1pljIx1LKNQn3biCqVeaN",
        "phone" => "+12155641230"
    ],
    [
        "name" => "Healing breeze massage",
        "id" => "482102624986422",
        "access_token" => "EAAOwgUANlsIBR4oVFnlIUJdVwCWyfbKYZBPiPlvZBAfXUpsPNuKl2tVqAh2nzFeoVy808391uAtcttWKnYVlEXvEvVo2EAZAZAXZA8xKo3KSIuxKvSKx7jNONlZBlaQiFZAMJMtuEeBD6P1F51P02PRMTWGACjv2VeGyeYYJTZBWk0hJ2ZALozeLqm5dinqF2kqVnSRiEPuqlc6kZC4sjmj8Xlykp0xjKfMXt0rAa9FpgZAjs1SWfyaDzkvCRyc",
        "phone" => "+14059062174"
    ],
    [
        "name" => "Dong tai xiang",
        "id" => "472015749333044",
        "access_token" => "EAAOwgUANlsIBR4yKai2D5ioaHHORl427tPF2kZB0cZCRwdyaQZBPEYHYA2FEV65nOUMo1PqzWJdm0eORqVFumCV8nX4f1ldwxcgXbMyGtZBRgYkPOibSeAHI7MLsD3X04fZBtOC8uqVKQJNMcZCZC98cbSOmOsbzEadDzwZC4KhtvWBHs6NB8ZCE2Vb41w0Egpgj2kCndkwgaPPVcjkwLdw1th7hET41yVOp0WZBZBjcudXMDUjdCxlD5ONCNbs",
        "phone" => "+15164838888"
    ],
    [
        "name" => "218 Golden Finger Spa",
        "id" => "443818528821970",
        "access_token" => "EAAOwgUANlsIBR8Bc2geQCDZBqNm9ZCJ5ihLxMLs6fWz5MbGKctYUqkc3e9EDh14ZA0p4lZB9NATJMKuw8AWLeN6gcswuEaRB2eNQg9oZC9kPA7HsqYIGxFVJnuIfLOK3zR9rwV6W8yZAfyva23IPv6RbHX4GE9YzN89SA6tO3Gn3A9fVZC62mfN2ja4dm9GkFcP8sThaXA3QcMKaDYnQaVBA23GdwYDZBouPgx4ORqIk9mBCCLPn8tz0wt6G",
        "phone" => "+16468699999"
    ],
    [
        "name" => "Sunshine Massage",
        "id" => "419136021290484",
        "access_token" => "EAAOwgUANlsIBRZBAjjonRZAZAC6meMy2nJIAFq5MLUD32yYEGfNShNuoKZBLx80prDlq044Wm9ZC3m0VX6tlPRdihdQViWklCbcnJzoZC5lqbldiZCubxu9HzGmZBCaLdMjD2fTeWcHZAr67A0XpmOVqlnAXX1CfKVO2GZCJUEj9WP9SiueO5LTZCFSWtbWxKLah717jRZBEimJinkilcZAELQyXj84ZAlYlQZClUxKKx6ghWMqpOtCWjcUR8iZBkoHHASKp",
        "phone" => "+13163700326"
    ],
    [
        "name" => "Happy Feet",
        "id" => "484684121386339",
        "access_token" => "EAAOwgUANlsIBRZCop2QrlzYcsoF4ZAPceWUZBfI76stNx71l4nBf5y9d4tJgfQ2T6ZCnzgWsAszAfDdw3OUIueJuujxC9juTerU418FbZBQwOsJgmfMWZCaRZCluDSbcg92zukb2Yh9stbP5J93LpN9yO7jjUwCceZAah4RGDBpX8m7SuAN9ra6CZChgwCqTE8ZA8LlHteRGx2KtP4HHGBQ7eDPonsNg80x6eECGJ7zF1cnzwG2AAYdBLUIHnpZBFDN",
        "phone" => "+13233730003"
    ],
    [
        "name" => "K Massage Spa",
        "id" => "399838303216928",
        "access_token" => "EAAOwgUANlsIBRzRHCEQsgmZCZAOgJDZBH6I31diL72fMHOdPGteWiKNWZARxjhDLDkPoOPNpqfQrPq0aZA4ByffhtrHrMmboZAOoOdojrUUOQDkGQowKakP7tKvhYXKN83qZAn13ACJJBrr2svZAa12tI6AqyKDnRwQ36g7ZAsEMnLb9aSEYu5aNRJZA7evUntv03BOH1nLmbTh4YSrMNQuN7wGFDBlExTmJCZCgPhc359rZA0ts3bBTImP6ZCCBWNwM5",
        "phone" => "+16366983568"
    ],
    [
        "name" => "Rainbow Spa",
        "id" => "374935872378815",
        "access_token" => "EAAOwgUANlsIBRyO7hinIaisandGRkkGtuaOrdhERKSIOZBsGNziVbvgkXHLy581vQZCqViCWXqzxc97VTobodZBZAbAvwZAeNTNeZARCHZAa85MrzuPAyEPq0znRrX1cXYB1kPtxgqfiIhyp7lXizIH12xamd86yZCOZCz3LctdAB4gYB7cOpE2T9eCzUhZBf1BjqeXtPZBAlQMlPIWMDhMutWIpjaqGoJol5SbZAV5NoHqqlEFBc6SVMcXAn6OkURZBQ",
        "phone" => "+16097560128"
    ],
    [
        "name" => "White Center Massage",
        "id" => "424694757390262",
        "access_token" => "EAAOwgUANlsIBR9WnrB9X8087RQmzV3jbgw4B0JQ8tZAliW6tA3tDS1z6HhcltJmRjCo3AwsG7ZAfh5fWCPlyioBaZB4JfBZBbM4ZBbgKIW13VIbZCMtx68y483iZBeEdpLKe3Q3ifDRx8VLIJ2MjLPfATMo9yKdMtZCTqLwh9GZBgTIeLvdyiLoo3rsJW3HtXQsZCKAxEmhJT2tfZA6BrcGlvI4LtUCLDOI7m3uiPXZAQ2cwz6qztEvmGzhmprU72YOx",
        "phone" => "+12067438371"
    ],
    [
        "name" => "Panda Foot & Spa",
        "id" => "443210198869489",
        "access_token" => "EAAOwgUANlsIBRZB0HeT48X7B3n8snNoi7F3wHreZBEJRoeZBwZBclMP1LgRJSNT4Cm9oEtt7kjhS2D6F26ma4ciugIEnUymL4CdX6u4wXoQDNdV3xftkaNZCV6ZAewssaoFxhA6ZCvB7ZAqKhR0SoTSjG5fwlOMcBN3JiH4C1iGe0GUT0o0R7ICpyU5jVAlKGOfmNzICqZA0J2QNbUIKoXRNJW1ldhEz5TGnpnCCzvmnahI6nWiNl5qW5uCgJfOjD",
        "phone" => "+12703144788"
    ],
    [
        "name" => "5 Elem Massage",
        "id" => "414693065064337",
        "access_token" => "EAAOwgUANlsIBR02eyERN6ZBuIrzRnMVuZBDsWrYOuYKf41JwZAtif6OyqvCVER4FpAXTzZC92Hu887nEahTshoKUGmqvNVzJUZAOSy4dELnIBIKYLmrvKWpJGjtLamQC7awkM0FFHZAoMgI8DqgzdzrCRKew0HVuKefv7GBNcpiIMLwzMVUTQNWKTIZAmkZChB9BmxWSgQg6ZAyBsglvdLCpls0UpT8drGVZART0OA2yvNazpW4UGAc0U5LGljW3mi",
        "phone" => "+12485938661"
    ],
    [
        "name" => "Sunny Spa Fort Wayne",
        "id" => "393349830525255",
        "access_token" => "EAAOwgUANlsIBRZC4AdJrbdqDpEXEpceXQKWOTHGfCwax3iNaojDNeBn65BIOo8V6lpEUbBunMqEvZBlc869U1mb4OH8e1jN2KmlwZBZCZAYhtH0D4OWod0cEtmZAaNg5X9b73fLETSzP23c0NfiekGSAP9ZBk9ajTNnkoeH7aLNTkTyn0e8mYOOCU679ZANDNenEoofR8wy9DQHbWy9vdhZBbKIxW7cKZCfmPpIgRoBEP0k8AZBmNwfvoa7EDPvUmvY",
        "phone" => "+12604989620"
    ],
    [
        "name" => "LEE SPA",
        "id" => "405223095997658",
        "access_token" => "EAAOwgUANlsIBRZCTNfzWEQoTEXOBNsNiJh99R0H52qvZBD8HJy4HMGAZBOsgt0R8KzdCjyty2isO1OxBZCROTBeZBwc3QcAlJJ3RkFIdOE9WxvVXm8rouMVjDA8z4uVZBGNSpVPOov845f7CnW7Qqxye9ZBoZCGYCq62UfhOQZCpny32p9LKiBaZCETzfZCQwQtdejm9RYqOZBDZB4eC6Txb4AfkeyGFn7wCoypKEwVAN33j4lVyAdCddlN7izO4RJ9ZC9",
        "phone" => "+15632097620"
    ],
    [
        "name" => "Monica Nail Salon",
        "id" => "404375842740547",
        "access_token" => "EAAOwgUANlsIBR3ypIWgQHWdnZCEtCceGCPG5KPQm51o7I1q101rupxJZCnNANjOIdZCla3Vvd1L0Yhq7bxVEieqlgJGfFAXoQmLV7daIJeZA7nF5Fnt2FpKDwlndcrWHPlmtxrYurjpMfMhA2UJPteIVS1nrKvKGzMevgvm3YCMrcCxfh2pQBoBUN63BkioIMQGvcQ9rlmXMu3JARmoYuVuHh32dNdqpOU5v5ioczoj9F4BYs4PLAlZB3ArpA",
        "phone" => "+16315495657"
    ],
    [
        "name" => "Panda Foot Spa",
        "id" => "332286923308415",
        "access_token" => "EAAOwgUANlsIBRybMWppl9yG2D7igNygdz6rlc6Asxn8fCYh2PSxvgueLRAQkxTCC86fzQ6I9gFwdWb7U3GxzzNb99yXuan3Wi2atYQWvbYztDrE74eWI1o3tyxuoo4EXTJL5EQD7ZC9kTrptQkykKjvO733HPTFfMGuDQyleQToycZCN5b8qZB23iqD3cAWOgFrhOk61whxEMBqZAl1brcEuULZBPZBLr5LcuZCmfAZCqLDpnMc7yPnfDnDSWRdD",
        "phone" => "+17736879815"
    ],
    [
        "name" => "Nice Spa",
        "id" => "343934065475698",
        "access_token" => "EAAOwgUANlsIBRZB3lhKteKifoUIOgv993BZBlAir76NlVoTxm4rgx3U4qAePYZBZBpDow2iTRRV4NEJeN7zA1qq3WT5uCKytHEkUxfykyqhsu50VHx7NuCZCuVbcFO9k65tZArgy2WwxEWQAuZAgG3WV3Vihg9vBLoFdo3mWB7mH3eJQuJ0GD284rJfNNwbXMYBdJfvAbuIOFko7JyktqsSfNYkOEn3Vbsd27EDTTSVm6dsLZBe8rxqWxUB3JZClY",
        "phone" => "+19297307778"
    ],
    [
        "name" => "Lucky Massage",
        "id" => "314348341751355",
        "access_token" => "EAAOwgUANlsIBR9LuQa26LIFQr96bLTKiivSTG9mRGzH96MpvcG0g2PClbHgWsZCdmZAKdAEEzqD4Kd28W8knU8OV1UQp7kVwFOX75KBj5GTq9k4XwWIKpukuMlgdGFTBuXSkVrNvNf6aZCZCSMPPlJlOtGmKtUiQwKUjk7VerkZAyr3ZA0OIm6LassFFih4xf8FkXRVjMUF2VZASiywuJKhHLyojZAyQPnMFils3Ou9Uf6jVyRmWZB1AJnNmtT3Xs",
        "phone" => "+15204518990"
    ],
    [
        "name" => "Apple Massage Therapy & Spa",
        "id" => "213223158551473",
        "access_token" => "EAAOwgUANlsIBRZCpd5Hi1zjGMoqqKIyQPZBFMqawGdmZA4PPRjKFnvG6iaUaYslqDzv5RIEvD8dZC1BciBR5BJK6TreQ9kJnk8JTmAxLOZAy6XiPmjA3tyQVU65rUo2WiXoBjKtJSgOzVc8HIxbPKROyfQKNhE1D4ZAZC4FhcJLGJEngbpmGcP41euxCIxI6IEfZAs9PMuyw5ZClZACdclJSiCkdRKdoZBEYYJi2Dm4K5vfjYtsFu8sXyQfCZABADvcZD",
        "phone" => "+16096744844"
    ],
    [
        "name" => "Eastern Massage Therapy",
        "id" => "237178112820010",
        "access_token" => "EAAOwgUANlsIBRz5NpbAqZBJRXx2qco1iZCXcXnYEGurzp5qpDjKz65gCIu458BZAD6sfPaeE4ZCqD58NuLuFnKYAsBreRWhLAvkHl1YvC2RfMTZBzwhL3uVhnMXDZAWT5VVyLgBvl5M0S5agMZCgXuhaQZBNwQTX9n8HECm2K8tl41ngAf7HY175HddjKt9rf63Ur6ZAh2q7hTqveHZBq8tZCZAheQaLPY4SIrafoQvvuLR6e53l06MEgBXR473Fyv0ZD",
        "phone" => "+17173299268"
    ],
    [
        "name" => "Aroma Massage Spa",
        "id" => "231191926749705",
        "access_token" => "EAAOwgUANlsIBRZBAZCtGoopdFmBxi0lZBfFuHzzhaj0KlS7mOMJfKMvETipUYTucqyRRMZBSc3c8y0Q2ym1EUV9yhcIpAKQCnBkpQ8Ftow31UZAspV87EyXqlZBZATVsXzkhd8MLqv5Bt2ZBwFpSW9ZBppJrZAc8sqldMBbEEAZBhsNlZBGBtBtf4Slrg4jnwpr4HAG0gZCZCa2iDHgh78i3XVvsMMqPBvfeJNvHkZBDRUQOL3w4KtGHZCeTkZBrop0HZB8MwZD",
        "phone" => "+19167898866"
    ],
    [
        "name" => "New fancy spa",
        "id" => "218812674656137",
        "access_token" => "EAAOwgUANlsIBR6f7iVcgyJFam1YLQFeSJC4EbK9ZBl94GdUf6LDUO6XpxYDULdkSN0ALExdHN6E6mkXIAOjFxqfE24KZBswIfbcvABHHOCcfbeLJjLS4HcRSiZAD3OXorIgN8UQE3Dcxhj5QDCKqXWHY3qQ3UkZA8TZBComvNyKSaGf0QFtmZApjcsrRZAdteIYf9Ehh4yYN8I7nB56h42H5WXrDksXKZC4ZCPNx3MrLoWdADXbGGHr5Gzmpd1rYZD",
        "phone" => "+12018053836"
    ],
    [
        "name" => "YY Foot Spa",
        "id" => "186827191190717",
        "access_token" => "EAAOwgUANlsIBR5cz9uZBHyG9zIFLlhqfCtbgU339mvw4zCGcsOlyVuwRZB18T3JsdSPFsyV9M7mxnBMcO8QPodtZCO11bJvfaJIW5vHxNEx6rJxoDvgbAbO9HpCn5S0TWOKXZAtkTZCzbZCb56w3le20N6gXX6c5wF88PZAlMdK40TQqSYMRLa31NOwe9amrZCvZAWUn9g1EbFyPXYFZBjp2YZCzgsYyFBWoDKwQb8YGAIwxn0uCK59LgQMRaamRFkZD",
        "phone" => "+17023531329"
    ],
    [
        "name" => "Asian Spa",
        "id" => "235473412975293",
        "access_token" => "EAAOwgUANlsIBRxGCVy3JHDXsPy0eLfcrlRGrBpm7buCgiL6btZA9dDeeyZBULX5Y4JTYGdP34A1XBRjjqlZCZCo4BuVcCj2oGMcyZAXedxmBbTCzTsk4SIQvZCR3m8EGTDazsbLKRjSL4KxPwL7dq9tsZBNrWXFjR1KfJ7tEWKQqyTZB734tEeHuJ4DJ4UdkkYBkkYw7dsZBqRTd8cK8u7Wtck8Ofqwe9kDXoUHrznN7aEhcSR0XjenBqvjYgcOoZD",
        "phone" => "+15027094199"
    ],
    [
        "name" => "Health Wellness Massage",
        "id" => "232586666597550",
        "access_token" => "EAAOwgUANlsIBRzJ5w8ZCaHK0pLWwdDTmwTNpapQYxp3ZBqapMgi5KfXn6QBNbxg18xNWIkevAuBUND122Kg9qycCXvyChec6KodqZCAcVd1tD9Bz5lQnIJYKojEiWGNOfVhWYkah7IsgvBVKW7CYpljlQaPPDhBUgvLInlrpXE5UQVNcBxWbfeGZAkajF9HxyIafKwIZAOoZCl70eJvgJCRlMSqUxDLahFenZBn5jJznyLRtr8yr3IHF0hz5MwZD",
        "phone" => "+16785415017"
    ],
    [
        "name" => "Green Health Massage",
        "id" => "204687396065942",
        "access_token" => "EAAOwgUANlsIBR2XZCUqvFtxZBmDB3nZAhuVDnc12yK7AqqIRDNL5yd2YnguhESXvXGZCALckI9SoDiysryYvZB5HtZBWyNIOcsCg13NNbFd9rNZABChaZC6BGnrIH5cZCneocVU3mN7WprrsGscuawZBIJbLZAF2PvZCPRxBcgqbgFzCDuvWFOT64LeVbl9dJvQSFAsheNrnDndPZBQBpf67GociwlNshEiXqf0ZAEitmxvNouHL0LpdlzE0CORKbJ8W4ZD",
        "phone" => "+16093739104"
    ],
    [
        "name" => "Vegas Massage",
        "id" => "199441446575837",
        "access_token" => "EAAOwgUANlsIBR9MNk7UkJxggUqi6GDiBOuVaJ8hD4OQXRD2mDdj9nAzrLhmCoIwQEfyuZAOEAJ87tAxjeWMtftqVbDINJPeG5fNu79U9D0LdyjIN4Ekf4XSZAlYBRRGIms1TdtKMVrYJeUzyNqxZAnhM2oEAwGGSSDBbI9TYQvUjKNiZBlZB1zcrIXQBxASwyHbZBHYF8qb9TjV29YM8DeIsfZB4l7vF1oJqbDhaNW5lzODDFj6Q9bnF7cH2j8ZD",
        "phone" => "+17023663712"
    ],
    [
        "name" => "Health Spa",
        "id" => "186183157904884",
        "access_token" => "EAAOwgUANlsIBR4jpdAN6dX9ny0epAir4VQPhQjLTNpLNDMaibJ5rF9YE1mzzHlfpMREAUvi0zxGKqoitJeDLa2t5ZARHtLkUnKxpWliLmewDs5RGN3FUMNHtkK79QJDuKZBgk4VdnFDpmdk79GHR8yh8Vot8DSHHGUll9H1bhmDZCZChFYG6ljftAv4ZCk8NuVdZBYYnA4EvlF1BKtJTUI8xHbv3MIqX1KnpssIEes0yQEZChVDzfZBaDy5ZAWpsZD",
        "phone" => "+16159137422"
    ],
    [
        "name" => "Foot spa & body care",
        "id" => "139979349194554",
        "access_token" => "EAAOwgUANlsIBR1krh4M1Qfc1PGgUqmPTwaNQQHCRpUx1BEidIZBbX5nuC51wZBXNUilIfkPzhbUZA03VUmNfNZBUZAtdwrpbfelX92AEctNcgV2xDw1XK6ZCFqndZCkSrp0yMQzZAvPaMxdOuls1t9zkjw5qgcNr8QYskfYL2ZCkDcwCYpG6eyhd8Rd0jQrM4ZCAT5Yttneu5ZCtaW9KxpVJjZC8vnZAOG48bPX9kNyagpkd1gFyYllXR2EQDYj2NvnEZD",
        "phone" => "+12074589984"
    ],
    [
        "name" => "Total Spa Massage",
        "id" => "139100612616603",
        "access_token" => "EAAOwgUANlsIBR9hGHnzhWD3qkCWnENv7NRlZAhtyBffs0DSZAoKgrhUtUQHsIvfAOIdPeLzgEdWwVaM0AkZATxqRsgIxXTJ9tBgqYpQVFDHW6uQy7RtpJDhMVkFIjcVRF0npiH8LyWZC2IeLwidtpSLALVtQVSEpfzIVih67Wd8LTs07PZAZAZCZAiCcHqkc0HUOhhRBZAXob6F6wsgRDpgVstGZACpNnpcCapxfvX1dAxBu5Vas7WXZCLi08nCUo8ZD",
        "phone" => "+13374991636"
    ],
    [
        "name" => "Anna Asian Spa",
        "id" => "119821534555047",
        "access_token" => "EAAOwgUANlsIBR60lyKf6XbT88YZBR9eSkLLH98VPDRGdXivXmQzy7VLLRA0b5UdHIc9mHbR4RnDPy14OdKN82NLGuZB17UviGh5eRXuduw7ofnGAGXs9UmkGcPlflRbgizj5UZAzFZBAn7tVK0VtuZAwJsvsZBfRkeZCB96D5NVjfd3JRDMU6zZAhvZAZBBaHZAEZAjjfDwv4ZCFGsmMl8tBrGzOLcxSfZCKXp75d2p3dbVbkO4q307vLu9ZBaNVmOoMJoZD",
        "phone" => "+19016074063"
    ],
    [
        "name" => "Peony Spa",
        "id" => "127299887134634",
        "access_token" => "EAAOwgUANlsIBRwn0ML8ZBjH7nJiVQJUPzGtHZBwD5u4zjwS7VsOkUeuvJDuORyYhS006EiZCZByzbLEj6ZBIKU8JIqQYxmRchFwjGWVZAB5cZB9B6nS3yujXTe2FpNF1AjVKkhpCKBZB2EmckYGvwBVjiSVlqGbDVVZCnMW7YXKX9sewOihgnUb5YCRBkJI0ZCOLQPSVX1NNlLFOgAnTPzZBXl0VOLVHdHvAoUkkaPhVA3Ta6tgcaPDwpxkoFZA2d6MZD",
        "phone" => "+17178051271"
    ],
    [
        "name" => "UU Massage Spa",
        "id" => "132104779983550",
        "access_token" => "EAAOwgUANlsIBR6kZABabj8e8AneSkeOefpv3FSZAtc4n3Ul9ZA3eEZBUCMJx2RmImKuONn71bnfPIAD1dEWFbQQZCvK1DTmq4kgZC73WjLWrZCWrjGDLU1KR1B6SiqrfVwmpZB0gZBsCMGajRJkW3ATLhlicA6lSGZBie1syk2bxyovUZBJYAYgZCsSWyG4Ddw28WGfwbJJnOxE7lfgYGBz5mUN7FnbXtqjQg9f4EsRR3MJPry4KDUHokcbdUZAW7m1QZD",
        "phone" => "+12063965381"
    ],
    [
        "name" => "Healing Hands Massage & Foot SPA",
        "id" => "126481480546448",
        "access_token" => "EAAOwgUANlsIBR08GE9pbJIZAQ1bbhZCRkVNE8ymkidZCZBHV7cwfHxZAOgvoFnvcf9SlACxIDvZBCfaShFUGgfE6ZBOeuNSSOqi09dawYKwDfvh9ZCvak57Aqvn61dSwZCZCe8ekmFpqqX7xZACT13s8xtVsda4V2Dub9hAKOR4mohZBwhcPdxg0jwDOUgebFbSfBh4oftbi9kgYzNP3bCTJAaT4ZBz8QM8gZASBSXJbYDBVDXK33ga1k6E9s1UB15eUQZD",
        "phone" => "+13609278077"
    ],
    [
        "name" => "New star spa",
        "id" => "117808614751586",
        "access_token" => "EAAOwgUANlsIBR5DvK42Tlw8ExECs9jZBMeMEdZCn8d6JwX9sRU6UbC6KDEj76dQb9LDEWioVaZA7f3jiexM16UFPrws7YSA2UyqHdhuhJO9fDPjZBXiS7tJyux5UjXfEKybkWkEnYwCQ10FOvo07ZAJlqIfJDKJoBiJ83KESagbsR8EmzaTxdVX6tRVOSROHqNqy6Ubz8Y8YHTFC9xcFUU0sykVl6A2xRbcq8Wkud9FTQAobco72YZAPDFqQcZD",
        "phone" => "+12678256666"
    ],
    [
        "name" => "JH New Life Body Massage",
        "id" => "114278058440309",
        "access_token" => "EAAOwgUANlsIBR1a0MsYdvCoCPgUVAnavffflf1twnsALPEUwpZB1fT0qGEY95iKcc1hkoglPuyobNgeTaC9MbEKFmduGLlYFfJrKMDM2ClpwAv7yK9wkvpA8BJ0dOZC1m97LUMIXq5nrvqj5mTgbx4VTnkDVcLAgJ5RRh50sLChz1rFH5Y7iEGklGeH9baxp1ez18ejGKu2SkKMYSmUAmXxJ3l66JnEFhZBGsVQpzt18CKeZANeZBfeR28V4ZD",
        "phone" => "+18016053163"
    ],
    [
        "name" => "Spring Garden Spa",
        "id" => "122094574358019408",
        "access_token" => "EAAOwgUANlsIBRZCM43WEuaXbZC5pzK8joI3ZAxJyZCsaOuDcL4YEIZA3UDZBH83ssPiUjeNQZCg2FGW7w9Ru3T2AjstuPmirwdZBSobdXFiKO9ZCxnXaCDGjanJeKVIRhQFgo7Ngnk3JcZAzQUVKrsvbZAhL8BJmK7dVkgq75PGToyw1S7keJ0tVDaAzZAdgJofQA9BEwIfbYYVV3PbZCEzygUMpvn4UbxSHyhqyekkhfNGZCFjUAJiC7E4PmM9HvImFeijgZDZD",
        "phone" => "+19292087095"
    ],
    [
        "name" => "Vip Foot Spa",
        "id" => "109567755504349",
        "access_token" => "EAAOwgUANlsIBR5aBXwhZAuEP1HwRZBcw6fAWyBLSMQfPOyiEEKd7qzdxkrl98xiKvUj399AZAlKdZCU4wQIc74VHR8MiuRJENzbXxqHc7Gqwg4dj998HIYW0T6aC3ZC6Vg6ISUsxsZCvLcuV7sASXtZC2X3ZBR10lpQZCLfku6ytM9BbxcSxT3PTXwDlVIUo8YxWeeSV2Un22UIZCC0Qngn0nmZAsmqLveyvgey5BsCgHkBZBpD21knoa64LfqCTWZAIZD",
        "phone" => "+18476683898"
    ],
    [
        "name" => "Perfect Spa",
        "id" => "117869174653691",
        "access_token" => "EAAOwgUANlsIBR8ZAhGyjvwJU33kXNbJYFj2xhYVVNguHK1gDZAYUkUW2C92ZCqOMN90qsM5rb3Qpv9SOAwlsZACqsZAgb7QlHsd3kpHg1MEzjCohvol97qZC27mysUQSZCYW47ZAAGjbHWh7Gh4iYZCQgWJZCoq8eqh5BqcoPLy7DQRssQ1pZAMp25xsqeCa09fBmvjwZAmlpCFQEZAURIx0msZCVidD3YESX2UNsxMlEq5BBOrg5yD9lGh0ist5OrrmsZD",
        "phone" => "+19293183562"
    ],
    [
        "name" => "A + Foot Massage",
        "id" => "103664462738217",
        "access_token" => "EAAOwgUANlsIBR6MZBDAkPrHYmXMEoWYno6ZCkazquDmrGZB0OAGPMIxGuyrH68P88ewvNdRDI6UhmWU6zjaeiTZCGwnegyZB2fh05Mw5NCX5NhYxRiDerm1CzSWdSzZAB9XoPlFyggdQ9YmuaEPvuRh76ei5xUEVbdwc9PZB48RMs1GulL7g0ZCDGAerZAMVF0ZCWWePyLJ8cyY4ZBKmhxnaAnxc8ZCLDry6ImH4WIfsXjkVuDtAAxZAU6A2IeCSdYGQZD",
        "phone" => "+12815689228"
    ],
    [
        "name" => "Cozy Foot Massage",
        "id" => "100398733069955",
        "access_token" => "EAAOwgUANlsIBRwiC7MqRlCt8tfHzFFta9EAC7V6We5ycT1CxHwCTjPsz6RaV7UZBBMFRqwXqupu4X7uvPJxKHt4O3KekOIKLqVzraOvxto6vZBHA90x7bxMFj6bVnivkFZAmZA2UoSvElP0TRrTKkqTT6SZA8ItEHHAnYNafFxRylczv5rZBfNrCO6NulVEJ9pLGABZCCx3IZAwuZBEaZABnQrf61xSyIHa5ugL5EL9eDcRJ7GacIZALvrCq2d7NUwZD",
        "phone" => "+12074859199"
    ],
    [
        "name" => "Relax Massage",
        "id" => "100923479677598",
        "access_token" => "EAAOwgUANlsIBRZBW3tnq7oPzl6bwagmz7QM05HLrr3X0Vj2kR6hMVvNJRARDeDCSbBz8x1wzLfGJmQU9WnLLnS1YcxBLFrs6t0TTKfQIAqzMVHiwc7mByc58YuZBxi5oDEeG4NcXN91eOlvAoNymGnkTkZAsZAE6Mtxp6Xjm8HFwRv4OHsQB3FnGjBP6kkXLk3wX8wjOu6S5yf8UR5Rb7UZAR5qwSwbZAKqlYuScRNbZAjfvYQcOj34YarLzVcZD",
        "phone" => "+16304325959"
    ],
    [
        "name" => "Raymond Green Spa",
        "id" => "114717928280595",
        "access_token" => "EAAOwgUANlsIBRZBSPZCxqZAhfPLsBWuHDPdgUGUZCgYinpzndKhWiIegTWTZAOHmn7kyz3XJFxNnzUsksrnGfcIJYgfPmSvBICeVIv1VzMaymngfgZCly2WCHZCoSwQZAwcOJ1KSnecuepUyvhiZCsEdAk0X1NZBcQEvO30HqDuIlRBmpMFJzCxcMmlnMX2ZAl44CuuGDzhs2UcKzJQV3rlsZBxz4wymtQtKdLGR8K5rfZCFtdL7yDU4u5YOVZAUs8E8AZD",
        "phone" => "+12074685416"
    ],
    [
        "name" => "Red rose spa",
        "id" => "114797458251798",
        "access_token" => "EAAOwgUANlsIBR9APmi6zLZCNwFRfg3vc75CYSppJZBhovwJ43asbZBEpeHiZBt9ylkwGqBlM6g0ZCw6h29dKoTyXqcDPgzBQRvZBTqiMHuxoakjIdVh99J0XZBHeBT9a1x5P58cu5OTlfqPxX6ts3KZCn1PI8MAulK5WEM8f1WsL3cMuNTO7vQlYyP5dFiZBJv44zx81rjRT4SdviNioMTTijLnQnga8PmNPz9cEnesmx1eRmSGowdZCyoNNnHMZAIZD",
        "phone" => "+13322226665"
    ],
    [
        "name" => "OK Massage",
        "id" => "109743442092983",
        "access_token" => "EAAOwgUANlsIBRZCxeWRWjGozfFZAGvVW50sKYnPgSu9EYNqbx6VYJcynRp0sBoBGtQK52Uk2srFCIGnQukyGO4H9yFWOFiZAKVdVpEDcH8jDnKv7JWifaCXWOlJkv8eoptUAHTjz04r5ZCr8PA04ySZBvRLyAJhE4sXTt1JPPhBDx1ywTffmKmVchmCAvI7Ow93BpSAevNwlMLyuB99WyGs0gusq21jrzannl5CCuZBibrZCoG5DOh2OnR8sF0ZD",
        "phone" => "+19099811116"
    ],
    [
        "name" => "Jian Min Massage Therapy",
        "id" => "112744918454123",
        "access_token" => "EAAOwgUANlsIBR9BZCKNpGG3qlfz3jycOJWibQTw4tIs4qQfhPXfn1wqPQk7GNZA9O7opJufCDFuUGKaC85QnJBZBkxthk7ZCA9x6HjfXZBVpp8ZAhz8Ie57xZBXmLB8UZCHhZAjSm6ZAds66IcKbbGRpng05vp5lYseQHi6X9XKNWZCKswx1rZCnll9RMrTPjaljoSCj4THsp8Amhu2NMneLtPUGQap1OmmuFpEgslduTbD7ZCzvsLTxizKfgueUG1swZD",
        "phone" => "+16172089288"
    ],
    [
        "name" => "Namastewellnessbodywork",
        "id" => "112481901801075",
        "access_token" => "EAAOwgUANlsIBRxyIMP6PDWQyMnVZAeALQ9ZC0nlq0aWPkthmyt782CRrcZCZAIHZBMPVVWdjTiWzvgCJxXkC125iYBizrvB1a7XaMZANS4zWsbjehnXKVMSTqIb7ydlNo7L8TabgM1FmXP2rGJ9r4QgiDMy5nlakvUC9ZAZCCNxMhtVgtUuPC4sVaZCOJtvyuCapKAUZApOb7ZBLWXwoVzbjGt8SxZA97yzzWjxDo3nX704wA7XrXoJmuWgXhdEFVbIZD",
        "phone" => "+19293330777"
    ],
    [
        "name" => "Lin Spa",
        "id" => "109090955407818",
        "access_token" => "EAAOwgUANlsIBRybgtvwSxG0T9yJHnhT16W6tBOXYkDy8Ikzhk9FEZAySaPgOF62PCEdQSuOd7fh0Wk4U2v3qFLKch833Wu92NslZCMnBKxvrI3A6tW7ZAGTWEO3pKTGsMPcllZB2N9JZAkmpKEExoZB0QwhFU7nsVxC5AKyk3qrZAOZA3kZBSYTq2hZCy8QjDCCe7zjDlLOqqyENmx2wHKvgqTDfMaHZBl6SRgF7uhTlrifA8ZAAhW3Rj5LC5mQ46vAZD",
        "phone" => "+19493801888"
    ],
    [
        "name" => "Sun Massage Therapy",
        "id" => "104428095875724",
        "access_token" => "EAAOwgUANlsIBRxrLPpjebuFZALe4MbjjkKurdHkpJMorUepl3ZANLoHTAnAnRV5TDNBH2BZCHSm7Ego9hGRroPrZAAHVoIzaKlyDZB19O0t8SAGBjmyqyEFvXSZCvyZAOiwNxknncKEJ2ToYa3CUcZBsHhcugsDVM6SQMTamPH20gZAo5rXZBxE2uxqOcqZAfF8X6t3BiPJ43T4hO5SF8YGJb0nztjyAXyScDTMuLGqYrUSX9uWaHvY2U9PTkT0kY0ZD",
        "phone" => "+16179248600"
    ],
    [
        "name" => "Mei li Soothing Massage / Aroma Touch",
        "id" => "105471802436827",
        "access_token" => "EAAOwgUANlsIBRwZAUYjv229259OOZAdh5YkWaXjc7K6nda0J8t9ZA54P9CJt0iP9IAFLTeZBjlClDRyACezEit1HLD3sfOHpZBF92IzM8MzcbRy1D0Iq0aQ3ceYc5tZAiZBHRgcDN8l7B5SPch4OfxsgVsQFAZBeQAZAEXCxV6Urq2c7DX6TZBifUG3x7Ak8GmwHxl9YIYTze6xKsedsG6gjvZCDJEFub70simnsmnKDesgG8oxgxZCksrwPtxZAylR4ZD",
        "phone" => "+17752470335"
    ],
    [
        "name" => "Foot Loose ",
        "id" => "108107662165216",
        "access_token" => "EAAOwgUANlsIBR4VCRhBUPBZAqrxlZAQWmQmy3OgnugBzIOKTo4aylIp81gfMUmmHq5gs2dxgk8Uoa2wVdz4vF7krvvzSGvgVZCixGUZB06DxhpfgGlNGNj7ga1XFzp7kDJQMmDqbjwTwELtwi4nBijX0Q7FWFrF7NWGRfABBlwkadScZBZBzsU8EUN6qCOssvUdDVMAxRiKUYFZCLzZA6VFCIn6wBhyI6W0oi4nZCL3U6tKfuhzwX5ScK42nTV5MZD",
        "phone" => "+13178834487"
    ],
    [
        "name" => "88 Massage Spa",
        "id" => "111908021775279",
        "access_token" => "EAAOwgUANlsIBR73z03isNDHq8DqleuRKFfZCpM6ZAykqG1rQ6Hb3ScpVF2PJnaYdCpQdbreTkDpuxQVGmytywCAKC5ZAt9qZCDszD1aFgjZCNWaBkqgBcicwZBqmoxtgmVvCKC9FakZAa7mKIRjPatRu1DxBjrVz6XAjKnh0b5TzSadZCdl8MWThxnaTK4NCCRjv0LpaSEHGj9mOi7TkZBoyVZCPv3Lr6h3pqE4aJ2BBpLTrns2RjhrbRBkDbiEpQZD",
        "phone" => "+18475335056"
    ],
    [
        "name" => "Best Foot Spa & Massage",
        "id" => "110391555246601",
        "access_token" => "EAAOwgUANlsIBR32vDdU9BsO4GYO3O7SLBkA558EZCZBA8FNXgakSmOQ6k5oXlVPdYQqk8L7Tvw35ULqkjp8q9BwZABwhdDqTJ2ZBBoTQHKK8rwZAp5f7vlK9S8YMoWD8UWZAuwuQK9GyDNuRlvUaKlyF8zQ9hZAwYZBCxCNWObbVP0ZAf2iqBbuYHdZBXaqDdZASHqlZBV6cyJUkHrKX8ZBIdOaPhbUTigm7iRlASWPSxcfGbtOnRCNXHxTexA105PaEZD",
        "phone" => "+12533526009"
    ],
    [
        "name" => "Jin Ding Inc",
        "id" => "105360775756934",
        "access_token" => "EAAOwgUANlsIBR7pWJ5sZAIIihQtgUqlJ3IGIDWJbc5ULAfFIbaFOLVl9XBx1OWt7SJ4fTv4P90jCAqrTwRq59cZCjQvAp7g1iRg9BVT3nP2dliS0OqbLpp768qx1OlB4Aa4G9zFuN4lG5OWx91rUmVEgs8p29LueZBTnO0ZCInjQI7X4vAFqJ2MKEVICweI9qLyoSnnGNne36m0xw0omc9zxdwh4qsc1bPxEev67pfmVlca23Vjlg3wO8FsZD",
        "phone" => "+13128775024"
    ],
    [
        "name" => "Diamond Spa LLC",
        "id" => "105426219082105",
        "access_token" => "EAAOwgUANlsIBR7sJ0FsrVMVHJN2ZCWllLXr3O8eJlsjTaAq8OfQigT0uJZCEZBiQKqgYzuGQgXPZAgiy5Ru0nHEHJwZCHjAB5nZC9swDzw3c2d2lkwJ1St8BhaIcwXDri4fH4ZBUkQ6jP7rYN3JgcDLWRJGEQdeZByTkGeEIybtsI1eL2uOzu40orWlQhrPCTpEbZBxhMeo1W4hVdmIgZBgdozwJV18QeGbzntPA2kuKb6DooMQTgskt8EzZBo0m94ZD",
        "phone" => "+19843900795"
    ],
    [
        "name" => "Sunriver Foot Spa",
        "id" => "112512821691227",
        "access_token" => "EAAOwgUANlsIBRy8HgKlke3bDJJMsIPta0fZC4gfvAKAJPqHIJAES1EJAwenZA8zOx5YDZBVUFjgZAcKjvEEr950YCqwUA8TgLIEVpZAqMpSARhM6ntuFZCcX5ddD2GghRIarf23fXXlti0z9jrpw5OyVKKfg5AZChpW2zYUyNTdXTGz5YNNo27ejaZB48DSkumKPyBjhKEITZAwZCwf3eocsUsQZAddA3tCWVABXA4FtbVHx4yaxx8dWDG1iOUKpHcZD",
        "phone" => "+13609613938"
    ],
    [
        "name" => "Lucky Massage",
        "id" => "105304535751116",
        "access_token" => "EAAOwgUANlsIBR6G2JgQQpD5mPfbPAu2XBe2GKdrJRa7iq8xROrBt9N1gfzWXNn90LEiLyMQGhn3QuQZB4gkYnw25sTmEcAtzLZClvj9K7mcUrnCd8lcRVidDpt21LTFx7leoFwLTRuLQretvUmtpJHxgf3x3ZBAe0B5FfsejXywUHKZAEsCG0CVdmbcjrZBlSxAh698UguF5DhZAFDyymwroRSs9t88SeQ2yr3SjpJT5KdZCABVmKnTXJZBU2FIZD",
        "phone" => "+17146136282"
    ],
    [
        "name" => "Qi Massage Therapy",
        "id" => "101102082841968",
        "access_token" => "EAAOwgUANlsIBRyV4dBftFcdHOWmIwAqAZCzA6dN3kGQelDPWGoLjNRkJi0zZAJsEnNzCYUZAveYqWbqq6IPE2STmBw27gABioZBz9pbBlDTMGVo1MfGm3TQggvzxh1eJsvuZAdlvgTQ7YPlTOsVisZCgDZC6jk4r1Yh7pAy2vVohxLAXW7SAoax8PZBZBQNk4xCsByB9le4Av3unYk6F2Gq7b8Fdj1SvxevijjenSeGAZARNOvAPjPoZBnDpCIFZBRMZD",
        "phone" => "+15713564103"
    ],
    [
        "name" => "Acupressure Foot Massage",
        "id" => "106323105616911",
        "access_token" => "EAAOwgUANlsIBRw81UEdBPyLoFiPUYE4nZB9lyJlCTXmm2QTrVoHZCTThulJUBhBJtKfc3Y5OK1MH9kzZAexM756RfO1SW0TrfxqO7csa9S3HN8T5aMxk2PsFK6LPZBYJo8wQ839cJzasclri6I2WJHpRtp9VWwJruCFegdhQFeTwFE3QtTIDUiVgv80oUGQSYghSkbncDlFoFNs7UaoX8z3uQHdwvDsI9VyM3bCdAGiZBCrEthNyfUX6X1eQZD",
        "phone" => "+17088827346"
    ],
    [
        "name" => "Natural Health Spa",
        "id" => "105088282397344",
        "access_token" => "EAAOwgUANlsIBR0ZAe3U5LoDgAJuCNcJ3fr7pwZCZCZBbpUSt7XSPXkLUMZCK5Cepg4q3CzaRHZAkChqUywxS0oMM6NJjqZAZBUzy4ZBoskBAp1so7Kh0vjUHwsZCYRJ7Ek56KonfcWXBQ8N2jeM4ceBy1B1oZCZBB2QaPiWrq2uGdL7RF9xL7QiSnY1yTypnZALfGfTu2mFqY0BFMNl18xoZBIYyu8lidHqqeBjdDx6tFp4P6fHcLDzNe9vosqnhspEj8ZD",
        "phone" => "+18056219616"
    ],
    [
        "name" => "Spring Foot Spa",
        "id" => "113364498220561",
        "access_token" => "EAAOwgUANlsIBR7bU7a8LzzPkQ82ytgpHm0VVwjyC0rjj1HTyCQsnlujjMlIsby7zy46iDObqj0jcbozGNkhLcROxHfPjNK19YmFSM2bXm5qngkauOA93eKxUO2q1ik2ReTxCzK9iLcFTcqGlufngIdtgW0409LbYJPWZCfdlCRoRjM25t6JLFeoZBpzJFS5VZBOTDQo04HPrr00kdpDSNZAyqSNHVrig0X037M2OvRuoqJ4LO4iFgM5ZAFyQZD",
        "phone" => "+12064575801"
    ],
    [
        "name" => "Lu Day Spa",
        "id" => "103306082569632",
        "access_token" => "EAAOwgUANlsIBR2Qnq1cce5i3rXPd9ufLY1yhdePNnScYRc0qQH0xOaZAi3zBxH5EcGZCnkfkzLXt5DzUB6wWoWZBxYQZCueGC9XhKInFY0whazn05z4MpOZBN0RSewk6669bpmEEHWXDXglgZAxZBcbNtlKKNVDZCTnQ4Uqv6DIzGx2pL4D6fc37yu9hPpvRedogIxaKY4lEsMK1IYIX2Dhu4fZA7Us8hoTxxMyHTllR6PZCroQ8pZCw70ocMFleU0ZD",
        "phone" => "+19292903777"
    ],
    [
        "name" => "Orchid's Spa",
        "id" => "102136389341648",
        "access_token" => "EAAOwgUANlsIBR26Wq7BEyXRRClmyDjCNdueej0XtpUb4JG4KSOkKp9mkS1M1dweLgwCb6ZCljRJVqz9UfVEpSHFrS5za9CVjm6mapg27yW4xFFG9a2nsaWrN9riMo5ZAVC3FM0okbfj3IjOTIdu4H7fTEbOnuLsklRqqjHsQpoTyc46t62FgYsFNgqIWZCa0MZCLJjZCMjKLI1mFlbByvN5V01KZCUhqPneVrMHP3MnRaYMQBbc3PUaZAr29wEZD",
        "phone" => "+12032105205"
    ],
    [
        "name" => "Angela Spa",
        "id" => "110947628435523",
        "access_token" => "EAAOwgUANlsIBR9rDzYZBXLxnOGLM1V4rLj6zdlZCEqDvdgZCzsOCaPHsOpbRXW3zf1Ehv9heA5XGZC2PPGZCevGZCZCtjb1bRZAZASOLcUVUPamo2NLDzub23MmFZBGZAjx0WfgSZC0ZB1UWUfG5oG2LdCXuFBBtG5kHkKlvxaU0iSZA1wllglEcrWGaJaFYoVZAWsmu3b1mctlBTqrQZAKPklTZBObRiTInp6Pjsporpe5uQCWIof0Vav991j3ziGT3dW7wZD",
        "phone" => "+16305448916"
    ],
    [
        "name" => "Asian Spa 4 You",
        "id" => "101469592735682",
        "access_token" => "EAAOwgUANlsIBRwxRA4Em0WLaa9ZALZBq6d1RNevHZCwHJ7zWbDBSrlsfgLf2SjE9rwZCaxq5wA12zexYZCT4vvUZC60FmAmYcRBMckpZCGkiSucaVuyMXNMh4kTKitZBDfwnIzaXM0zZC5Fw8ZAtZBNcBkovqDgrCeKzRhjKP2XHPny4KCHvbsOED86b9UPJJoJTPznTIIuBsuCa6wyY0r1n8XPcFiLjZCUqjFZCqCwTZBw4atL9YUOna6uqmZCvQBJTZBcZD",
        "phone" => "+15023985022"
    ],
    [
        "name" => "Binarhythm lnc.",
        "id" => "105229778993002",
        "access_token" => "EAAOwgUANlsIBRzGOZBO7auSnk07wDlXhRIgLU3JcfHdCmDKXoZCnoNVnHWfdX2XONr4Gm0ECDfmtqQxw19bHreXukhW9kucIRZBRlM17Ao2xLhR34maIBCXMwAbwe998ZBALApzso6icHcxysDIohF0so2ZAfj6JA8uP6oUgOZAe3bZBXQxZBIvZBudZAejF95ZBXW1jXOgtde3a06TUgvuN7HJXWGH8Hdq8L6MPb9DZB8wnocpw9Adt8vFPnMQXDkgZD",
        "phone" => "+14122069270"
    ],
    [
        "name" => "Total Spa Massage",
        "id" => "104473162267706",
        "access_token" => "EAAOwgUANlsIBRZCCrYyT8NUL9UeejFQZBaZCZBo82BN0e5s5roTmHYV1GRIgCiZBNvv4B2HCrEPE4VNQdgDbqZBTFGHZBCkz3RmoeRedkG6DrNbvswZB63c5ZCqOUa44O9iLNnghdURlXmeBtn7nQLoGBfqOYPDv0dqq34w0x6Y3CcZCQKOIjSoZAFt9uo8ZC3jfFMcdD1NL62lJvHfjedeq7d9GIc4txbxFV73LmeV6LCSZBLEwHqJX6BVVnKzEbwY8ZD",
        "phone" => "+13375630868"
    ],
    [
        "name" => "YY foot spa",
        "id" => "107468891682590",
        "access_token" => "EAAOwgUANlsIBR5l7ZCobCpBBvNSwE9WbUHTz9SatwtU8IZB1YCDKsliX7Sq1bAyDgUkBb8WGG5XOIIJvXqcWZBz1aTJvD6mjy9uGTtc6JSRbNUq0ZATaFkYPcfZAaKtlYU1TkfjGIJGq1rFnTdY7Cc2d4XxLjMiyC5GwgSJxLR7EUynXwXF4UMdNZCGv7QBZB572pSyDUZAA0UwONa8f9bV1tGJOi5EN3gKdTAsURawplxexAlQixHaWribWnrMZD",
        "phone" => "+17023531329"
    ]

];

// 2. 营销文案池
$textPool = [
    "Stressed out? Sore muscles? It’s time to give yourself the break you deserve. 💆‍♂️✨ \n\nOur professional massage therapists are here to help you unwind, relieve tension, and restore your energy. Whether you need a deep tissue massage to melt away stress or a relaxing foot reflexology session, we’ve got you covered. \n\n🌸 Clean environment, professional service, and ultimate relaxation. \n\n📞 Call us today or click the link below to book your session! Walk-ins welcome! 👇",
    "Feeling exhausted after a long work week? 😩 Give your body a total reset! \n\nOur customized therapeutic massage is perfect for melting away muscle tightness, improving circulation, and recharging your mind. From head to toe, let our expert therapists bring back your vitality. 🌿\n\n✨ Cozy private rooms & Premium oils. Experience pure bliss today! \n\n📞 Walk-ins welcome or call us directly to secure your spot now! 🏃‍♂️💨",
    "Your wellness journey starts here! 🌸 Take a timeout from your hectic schedule and step into total comfort. \n\nWe specialize in Swedish relaxation, deep tissue target relief, and acupressure reflexology designed to target your chronic pain points. Leave your worries at the door and treat your body right. ✨\n\n📌 Professional, clean, and top-rated local care. \n\n📞 Contact us now to check availability! Limited slots available for today! 👇",
    "Say goodbye to neck pain, lower back tension, and everyday fatigue! 🙅‍♂️ \n\nOur premium spa services offer perfect combination of deep muscle healing and peaceful relaxation. Perfect for individuals or couples looking to unwind. You are in expert hands! 💆‍♀️🌟\n\n🍃 Clean sheets, calming music, and top-tier therapists. \n\n📞 Book your ultimate escape now! Call or walk right in! 👇",
    "Stuck at a desk all day? Text neck got you down? 💻😩 Don’t let muscle tightness ruin your week!\n\nOur specialized Office Syndrome Therapy focuses on releasing deep knots in your neck, shoulders, and lower back. Bring back your flexibility and melt away that stubborn tension with our targeted deep tissue techniques. 🌿✨\n\n📌 Target relief, zero fluff, and instant lighter feel.\n\n📞 Stop pushing through the pain! Call us now or DM to book your desk-detox session! 👇",
    "Finally clocked out? 🔋✨ Don't take your work stress into the weekend. It's time for a total body recharge!\n\nStep out of the hustle and into pure comfort. Our premium full-body oil massage is designed to improve circulation, calm your nervous system, and help you get the deep sleep you’ve been missing. 🌙🌸\n\n🍃 Premium essential oils, cozy private rooms, and complementary herbal tea.\n\n📞 Treat yourself because you earned it! Call or walk right in to claim your spot! 🏃‍♂️💨",
    "Escape the chaos and elevate your wellness routine. ✨🕊️ You deserve more than just a quick fix—you deserve an experience.\n\nIndulge in a premium, customized massage session tailored exactly to your body’s needs. Blending aromatherapy with expert touch, we create a sanctuary where you can truly let go. 💆‍♀️🌟\n\n🌟 Five-star local care, pristine environment, and elite certified therapists.\n\n📞 Spaces are highly limited for premium slots. Contact us today to secure your luxury escape! 👇",
    "Need a massage but waiting for a sign? THIS IS IT! 📢 Drop the stress without dropping a fortune!\n\nWe are running a limited-time special for new clients! Experience top-tier therapeutic relief, premium service, and ultimate relaxation at an unbeatable value. No hidden fees, just pure bliss. 🎉🔥\n\n✨ 100% satisfaction guaranteed, fresh linens for every guest, and expert care.\n\n📞 Slots are filling up fast for today! Call us immediately or click below to lock in your discount! 👇",
    "Physical exhaustion is often just your mind crying out for peace. 🧘‍♂️🌿 If you've been feeling anxious, overwhelmed, or sleepless, come hit the pause button.\n\nLet the soothing music, calming scents, and expert hands melt away your mental load. This isn’t just a luxury—it’s necessary maintenance for your soul. 🌙💫\n\n🌸 Deep sleep induction, anxiety relief, and holistic wellness care.\n\n📞 Your mental reset is just one phone call away. Reach out now and let us take care of you. 👇",
    "Listen to your body—pain is not something you just have to live with! 🛑 \n\nWhether it’s chronic lower back stiffness, tight shoulder blades, or repetitive strain from daily lifting and walking, our deep tissue therapy goes right to the root of the problem. Realign your muscles and restore your pain-free mobility today. 🌿💪\n\n✨ Experienced therapists & Deep pressure target relief.\n\n📞 Your body will thank you. Call us now or walk right in to get immediate relief! 👇",
    "Crushed your workout but paying the price with extreme soreness? 🏋️‍♂️💥 Don't let lactic acid slow down your progress!\n\nOur specialized Sports Recovery Massage focuses on deep muscle flushing, stretching, and releasing stubborn myofascial knots. Speed up your muscle recovery, prevent injuries, and get back to peak performance faster. 🏃‍♂️💨\n\n📌 Deep muscle flushing, targeted stretching, and instant lighter feel.\n\n📞 Professional local care. Call us or stop by today to lock in your session! 👇",
    "Quality sleep shouldn't be a luxury, but high stress makes it feel like one. 🌙✨ \n\nIf your mind won't stop racing and your muscles are too tense to rest, let our Premium Aromatherapy Massage break the cycle. Combining calming essential oils with slow, rhythmic strokes, we lower your cortisol levels and prepare your body for the deep, restorative sleep you've been missing. 🕊️🌿\n\n🌸 Mind-body reset, premium warm oils, and total sensory relaxation.\n\n📞 Spaces fill up fast for evening relaxation! Call us now to secure your peaceful escape! 👇",
    "The best wealth is health, and the best gift is relaxation. 🌸 Give your body the routine maintenance it deserves!\n\nRegular massage isn't just pampering—it's essential care to keep your circulation flowing, your joints flexible, and your immune system strong. Step into our spotless, tranquil sanctuary and let our certified specialists take care of the rest. ✨💆‍♂️\n\n🌟 Pristine certified environment, fresh linens, and top-tier local service.\n\n📞 Invest in your wellness today! Call or walk right in for instant rejuvenation! 👇",
    "Double the relaxation, double the joy! 💆‍♀️💕 Life is better when shared.\n\nGrab your partner, your best friend, or a family member and join us for a premium side-by-side relaxation session. It’s the perfect way to catch up, bond, and unwind together in a cozy, private atmosphere. Escape the noise of the world together! 🌿🥂\n\n✨ Deluxe private double suites & Customized pressure for each guest.\n\n📞 Premium couple/friend slots are highly limited for today. Call us now to book! 👇",
    "Feeling unusually heavy, sluggish, or dragged down by the changing weather? 🍃🌧️ Time to detoxify your system!\n\nOur Lymphatic Lymph Drainage & Acupressure Reflexology session is exactly what you need to boost your metabolic rate, eliminate water retention, and flush out unwanted toxins. Wake up your vitality and feel lighter instantly! 🌟🔋\n\n📌 Metabolic activation, toxin flush, and natural energy reboot.\n\n📞 Don’t let fatigue hold you back! Call or walk right in to claim your natural energy reset! 👇",
    "Woke up with a stiff neck or a sudden lower back pinch? ⚡😩 Don't just suffer through the day!\n\nOur targeted Trigger Point & Deep Muscle Therapy is designed to quickly release severe spasms, unlock restricted joints, and get you moving freely again. Skip the pills and let our expert hands gently melt that painful knot away. 🌿🏃‍♂️\n\n📌 Emergency knot release, fast relief, and certified therapeutic care.\n\n📞 Don’t wait for it to get worse! Call us immediately or walk right in to get unlocked! 👇",
    "To all the hard-working moms and dads out there—when was the last time you took care of YOURSELF? 🍼👶 Desks, lifting kids, and endless chores take a heavy toll on your body.\n\nEscape the chaos for just one hour. Step into our peaceful, quiet sanctuary and enjoy a blissful full-body oil massage that is 100% focused on re-energizing YOU. You can’t pour from an empty cup! 🌸✨\n\n🍃 Deep muscle melting, absolute quiet time, and holistic energy reload.\n\n📞 You’ve earned this break! Call us now to check today's private room availability! 👇",
    "Real men take care of their bodies. 🏋️‍♂️💼 Tight shoulders from heavy lifting? Lower back fatigue from driving or sitting in meetings all day?\n\nOur High-Pressure Deep Tissue Massage is tailored specifically for men who need serious tension relief. We use firm, therapeutic pressure to realign deep muscle layers and eliminate stubborn chronic stiffness. No fluff, just results. 🌿🔥\n\n📌 Maximum pressure control, deep knot targeting, and total physical reset.\n\n📞 Take care of your machine. Call or walk right in to secure your slots now! 👇",
    "Finally, the weekend is within reach! 🔔✨ Don’t carry this week’s heavy work stress into your days off.\n\nStart your weekend right with a complete Head-to-Toe Relaxation Massage. Let the calming aromatherapy and hot stone therapy flush out the exhaustion of the past 5 days, so you can actually enjoy your free time with a light body and a clear mind. 🔋🌙\n\n🌸 Perfect weekend kickoff, premium calming ambiance, and premium essential oils.\n\n📞 Weekend slots fill up fast! Call us directly or click below to lock in your bliss! 👇",
    "Looking for the perfect gift for someone who has everything? 🎁✨ Give them the gift of ultimate relaxation and zero stress!\n\nOur Premium Spa Gift Certificates are ideal for birthdays, anniversaries, or just to say 'thank you' to someone special. Treat your loved ones, friends, or hard-working employees to an unforgettable therapeutic experience they will truly appreciate. 🌸🕊️\n\n🌟 5-star rated local service, fresh linens, and customized wellness care.\n\n📞 Purchase a gift voucher today! Call us or drop by our front desk for quick setup! 👇",
    "Loyalty deserves to be rewarded! ⭐️ We love our local community, and we want to thank our regular clients.\n\nAsk our front desk about our Loyalty Wellness Pass today! Save big on every single visit while enjoying the same top-tier, consistent therapeutic care from your favorite certified therapists. High-end relaxation meets unbeatable local value. 🎉🌿\n\n✨ Fresh sheets for every guest, premium heated oils, and 100% satisfaction guaranteed.\n\n📞 Ready for your routine maintenance? Call us now or walk right in to claim your spot! 👇"
];

// =================【执行引擎区域】=================

// 📌 核心修复逻辑：声明服务器本地图片的绝对路径（请根据您站点的实际存放位置调整）
$localMainPath = __DIR__ . '/png';       // 主目录在本地服务器的绝对路径
$localAddPath  = __DIR__ . '/png/add';   // add子目录在本地服务器的绝对路径

// 🌐 线上对外访问的域名根路径
$webBaseUrl = "https://www.334sunspa.com";

// 🚀 启动时全量扫描本地物理目录，抓取所有真实存在的文件（无视数字断层、无视png/jpg混杂）
$mainPictures = [];
if (is_dir($localMainPath)) {
    foreach (scandir($localMainPath) as $file) {
        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg'])) {
            $mainPictures[] = $file;
        }
    }
}

$addPictures = [];
if (is_dir($localAddPath)) {
    foreach (scandir($localAddPath) as $file) {
        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg'])) {
            $addPictures[] = $file;
        }
    }
}

// 异常安全熔断阻断器
if (empty($mainPictures) || empty($addPictures)) {
    die("<pre>❌ 严重错误：未能在指定的本地物理路径下扫描到任何图片文件！请检查 __DIR__ 路径配置。</pre>");
}

set_time_limit(0); 
header('Content-Type: text/html; charset=utf-8');
header('X-Accel-Buffering: no'); 
ini_set('output_buffering', 'off');
ini_set('zlib.output_compression', 'off');
while (ob_get_level()) { ob_end_clean(); }
ob_implicit_flush(1);

echo "<pre>=== 🚀 独立矩阵多图自动发帖程序本地动态扫描版启动 ===\n";
echo "📊 [物理扫描结果] 主池共识别: " . count($mainPictures) . " 张图 | Add池共识别: " . count($addPictures) . " 张图\n";

foreach ($pageMatrix as $index => $page) {
    $num = $index + 1;
    echo "------------------------------------------------\n";
    echo "[{$num}] 正在处理主页: {$page['name']} (ID: {$page['id']})\n";

    // 🌟 逻辑 1：从文案池随机选取一条文本
    $randomTextKey = array_rand($textPool);
    $selectedPostText = $textPool[$randomTextKey];
    echo "   [文案] 随机选取了第 " . ($randomTextKey + 1) . " 号营销文案进行发布。\n";

    // 🌟 逻辑 2：从扫描到的真实文件名数组中，各自随机抽取 1 个文件名
    $randomMainFile = $mainPictures[array_rand($mainPictures)];
    $randomAddFile  = $addPictures[array_rand($addPictures)];

    // 🌟 逻辑 3：精确拼接出绝对不会报 404 的线上图片访问网络路径
    $currentImageUrls = [
        $webBaseUrl . "/png/" . $randomMainFile,
        $webBaseUrl . "/png/add/" . $randomAddFile
    ];

    echo "   [图片组合] 主池匹配: {$randomMainFile} | Add池匹配: {$randomAddFile}\n";

    $mediaIds = [];
    $uploadSuccess = true;

    // 循环上传抽取的这两张不同根目录配图
    foreach ($currentImageUrls as $imgKey => $url) {
        $imgNum = $imgKey + 1;
        $photoUrl = "https://graph.facebook.com/v25.0/{$page['id']}/photos";
        $photoParams = [
            'url'          => $url,         
            'published'    => 'false', 
            'access_token' => $page['access_token']
        ];

        echo "   [+] 正在上传第 {$imgNum} 张配图... ";
        $photoResult = curlPost($photoUrl, $photoParams);
        $photoArr = json_decode($photoResult, true);

        if (isset($photoArr['error'])) {
            echo "❌ 失败! 原因: " . $photoArr['error']['message'] . "\n";
            $uploadSuccess = false;
            break; 
        } elseif (isset($photoArr['id'])) {
            $mediaIds[] = ['media_fbid' => $photoArr['id']];
            echo "✅ 成功\n";
        } else {
            echo "❌ 失败! 返回未知内部响应: " . $photoResult . "\n";
            $uploadSuccess = false;
            break;
        }
    }

    if (!$uploadSuccess) {
        echo "⚠️ 由于图片上传不完整，跳过当前主页的帖子发布。\n";
        continue;
    }

    // 绑定多图并正式发布到主页 TimeLine
    $feedUrl = "https://graph.facebook.com/v25.0/{$page['id']}/feed";
    $feedParams = [
        'message'        => $selectedPostText,
        'attached_media' => json_encode($mediaIds), 
        'access_token'   => $page['access_token']
    ];

    // =================【新增：一键拨打电话 CTA 按钮 (方案 B + A 双重保障)】=================
    $phone = $page['phone'] ?? '';
    if (!empty($phone)) {
        // [兜底保障]：为防止部分老旧客户端或多图模式下纯按钮被折叠，在文案末尾追加电话文本
        $feedParams['message'] .= "\n\n📞 Call Now: " . $phone;
        
        // [核心功能]：Graph API 原生 CALL_NOW CTA 按钮（方案 B）
        $feedParams['call_to_action'] = json_encode([
            'type' => 'CALL_NOW'
        ]);
    }
    // =========================================================================================

    echo "   [+] 正在发布带一键拨号按钮的正式多图帖子... ";
    $feedResult = curlPost($feedUrl, $feedParams);
    $feedArr = json_decode($feedResult, true);

    if (isset($feedArr['error'])) {
        echo "❌ 帖子发布失败! 原因: " . $feedArr['error']['message'] . "\n";
    } elseif (isset($feedArr['id'])) {
        echo "🎉 多图贴文(含一键拨号)发布成功! (Post ID: {$feedArr['id']})\n";
    } else {
        echo "❌ 帖子发布失败! 原因: " . $feedResult . "\n";
    }

    // 安全休眠（矩阵防频繁检测）
    $sleepTime = rand(15, 30);
    echo "   [休眠] 触发安全间隔，休眠 {$sleepTime} 秒...\n";
    sleep($sleepTime);
}

echo "------------------------------------------------\n";
echo "🏁 全量主页的随机多图矩阵任务全部执行完毕！\n";
echo "</pre>";

/**
 * 带有超时控制和防挂死机制的 cURL 请求函数
 */
function curlPost($url, $data) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); 
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);        
    
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $res = curl_exec($ch);
    
    if (curl_errno($ch)) {
        $error_msg = curl_error($ch);
        $res = json_encode([
            'error' => [
                'message' => '服务器底层 cURL 错误: ' . $error_msg
            ]
        ]);
    }
    
    curl_close($ch);
    return $res;
}