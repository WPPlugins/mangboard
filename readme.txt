=== Mang Board WP===
Contributors: kitae-park
Donate link: http://www.mangboard.com
Tags: mangboard,board,bbs,bulletin,gallery,image,calendar,seo,plugin,shortcode,social,korea,korean,kingkong,kboard,망보드,한국형게시판,게시판
Requires at least: 3.8.0
Tested up to: 4.3.1
Stable tag: 1.0.9
License: GPLv2
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Mang Board is bulletin board (Homepage 제작에 필요한 다양한 기능을 제공하는 한국형 게시판 플러그인입니다)

== Description ==

**Mang Board WP란??**

* Mang Board WP는 워드프레스 플러그인 형태로 제공되는 프로그램으로
자료실 게시판, 갤러리(Gallery) 게시판, 캘린더(Calendar) 게시판, 회원관리, 통계관리, 쇼핑몰, 
소셜로그인, 소셜공유, 검색엔진최적화(SEO) 등의 다양한 기능을 제공합니다.

**Mang Board 의 장점**

* 빠르게 변화하는 기술, 플랫폼에 보다 쉽게 대응할 수 있다
* 커스터마이징을 위한 게시판으로 구조를 쉽게 변현할 수 있다
* 데스크탑, 태블릿, 모바일 등 다양한 디바이스에 맞는 반응형웹 구축이 가능하다
* 플러그인 기능을 통해 다양한 기능을 추가할 수 있다
* 다국어 기능 및 보안 인증서(SSL) 기능을 지원한다

**Mang Board Support**

* Homepage: http://www.mangboard.com
* Naver Cafe: http://cafe.naver.com/wpschool
* Demo: http://demo.mangboard.com

== Installation ==

* Upload the entire "mangboard" folder to the "/wp-content/plugins/" directory.
* Activate the plugin through the 'Plugins' menu in WordPress.

 
== Screenshots == 

1. Board Skin
2. Gallery Skin
3. Calendar SKin


== Changelog ==

= 1.0.9 =
* 시간대 : UTC+9 시간 설정시 시간 오류 수정 (snu2han님 감사합니다)
* 우커머스 관련 테마와 충돌을 막기 위해 jquery-ui.css 파일을 관리자 페이지에서만 사용하도록 수정
* Gallery 스킨 : 카테고리 탭메뉴 Ajax 방식 버그 수정(snu2han님 감사합니다)
* Gallery 스킨 제목이 2줄로 넘어가지 않도록 CSS 수정
* Gallery,Calendar 스킨 우측 사이드바가 하단으로 내려가는 버그 수정 (전인수님 감사합니다)
* 최근 게시물 위젯 13자 넘어가는 제목 글자는 "..." 표시하도록 설정 (snu2han님 감사합니다)
* form 모델 연락처=>이메일로 수정

= 1.0.8 =
* 대시보드 최근글 목록 20개=>10개로 수정 및 버그 수정
* 비밀글 비밀번호 일치하지 않는 버그 수정 (snu2han님 감사합니다)
* 답글 작성시 카테고리 설정 기능 추가 (snu2han님 감사합니다)
* 최근 게시물 위젯 등록 안되는 버그 수정 (snu2han님 감사합니다)
* 갤러리 스킨 이미지 세로 높이 고정 (쿡프레스님 감사합니다)
* 관리자 회원 동기화 기능 추가
* 댓글 개행 문자 기능 추가
* minor bug 수정

= 1.0.7 =
* 관리자 검색 버그 수정
* 게시판 설정 버그 수정(2~3단 카테고리, 게시판 상,하단 내용)
* 버튼 CSS 코어=>스킨으로 이동

= 1.0.6 =
* 대시보드 버그 수정
* 워드프레스 플러그인 readme.txt 파일 수정

= 1.0.5 =
* 대시보드 기능 추가
* 최근 게시물 버그 수정

= 1.0.4 =
* 워드프레스 플러그인 readme.txt 파일 수정

= 1.0.3 =
* 워드프레스 플러그인 등록을 위한 전체적인 API 구조 변경
* 파일 관리 시스템 버그 수정 및 구조 변경
* 첨부파일 다운로드 방식 수정
* 보안 취약점 점검 및 수정
* bbs_basic 스킨 CSS 파일 수정

= 1.0.2 =
* 업데이트 호환성을 높이기 위해 버젼별 파일 분리 작업
* 보안 기능 수정

= 1.0.1 =
* 스마트 에디터 2.3.10 => 2.8.2 업그레이드
* 네이버 애널리틱스 기능 추가
* RSS 기능 추가
* 디비 버젼체크 기능 추가
* 테스트 코드 삭제

= 1.0.0 =
* Release (2015.09.01)