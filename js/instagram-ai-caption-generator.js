(function () {
	'use strict';

	const root = document.querySelector('[data-caption-gen]');
	if (!root) {
		return;
	}

	const TEMPLATES = {
		English: {
			Casual: {
				Short: ['Just {topic}. That\'s the vibe today.', 'Living for this {topic} right now.', '{topic} energy all day long.'],
				Medium: ['Can we take a moment for {topic}? Honestly, it\'s everything I needed today. What do you guys think?', 'Currently obsessing over {topic}. It\'s the little things that make a big difference.', 'Here\'s a little {topic} to brighten your feed. Hope everyone is having a great day!'],
				Long: ['Let\'s talk about {topic}. I\'ve been thinking about this a lot lately and honestly, it\'s completely changed my perspective. There\'s just something so special about it that I can\'t quite put into words, but I had to share. Have you ever experienced this?', 'Story time about {topic}! I never thought I\'d be this excited to share this with you all. It\'s been a journey getting here, but looking back, every moment was worth it. Here\'s to embracing the process and enjoying the ride.', 'Woke up today and decided to fully embrace {topic}. Sometimes you just have to lean into what brings you joy and forget about the rest. This has been my favorite discovery lately and I\'m not looking back.']
			},
			Professional: {
				Short: ['Introducing {topic}. Excellence in every detail.', 'A closer look at {topic}. Quality you can trust.', 'Elevate your experience with {topic}.'],
				Medium: ['We are proud to present {topic}. Our team has dedicated countless hours to ensure we deliver the best possible value to our community.', 'Exploring the impact of {topic}. As industry standards evolve, staying ahead of the curve is more important than ever.', 'Key insights on {topic}. We believe in transparent, quality-driven solutions that empower our clients to achieve more.'],
				Long: ['We are thrilled to officially announce our latest initiative regarding {topic}. After months of rigorous research, development, and testing, we have created a solution designed specifically to address the core needs of our industry. We remain committed to innovation and excellence in everything we do.', 'The landscape is changing, and {topic} is at the forefront of this transformation. In today\'s competitive environment, leveraging the right strategies and tools is essential for sustainable growth. Our experts have analyzed the trends to bring you actionable insights that drive real results.', 'A comprehensive overview of {topic}. As part of our ongoing mission to deliver unparalleled service, we are continuously exploring new methodologies to enhance our offerings. This milestone represents a significant step forward in our commitment to long-term success and client satisfaction.']
			},
			Funny: {
				Short: ['{topic} because adulting is hard.', 'Me 🤝 {topic}.', 'I survived another meeting just to post about {topic}.'],
				Medium: ['They say money can\'t buy happiness, but it can buy {topic}, and that\'s basically the same thing.', 'My wallet is crying but my heart is happy. {topic} was definitely a necessary purchase, don\'t judge me.', 'Currently accepting donations to fund my obsession with {topic}. Serious inquiries only.'],
				Long: ['Let me tell you a tragic story about {topic}. It started with \'I\'ll just look\' and ended with me questioning all my life choices. Send help, or better yet, send snacks. But mostly, just validate my decision to fully commit to this.', 'If anyone asks, I was being highly productive today. And by productive, I mean I spent three hours researching {topic} and zero hours doing actual work. You\'re welcome for my dedication to the important things in life.', 'I\'m at that age where {topic} excites me more than going out on a Friday night. I\'ve officially peaked, and honestly, I\'m completely fine with it. Now if you\'ll excuse me, I have some very important sitting around to do.']
			},
			Inspiring: {
				Short: ['Your only limit is you. Embrace {topic}.', 'Small steps with {topic} lead to big changes.', 'Believe in the power of {topic}.'],
				Medium: ['Every great dream begins with a dreamer. When it comes to {topic}, never let doubt hold you back. Keep showing up every single day.', 'Success is not about perfection—it is about progress. Pour your passion into {topic} and watch the transformation unfold.', 'Turn your passion into purpose. {topic} is a gentle reminder that the best time to start was yesterday, and the next best time is right now.'],
				Long: ['Growth is never accidental. It takes courage, patience, and the willingness to show up when no one is watching. Through {topic}, I\'ve learned that every challenge is simply an invitation to level up. Trust the timing of your life, stay consistent, and remember why you started.']
			},
			Luxury: {
				Short: ['The art of {topic}. Timeless elegance.', 'Redefining sophistication through {topic}.', 'Pure indulgence in {topic}.'],
				Medium: ['Curated for those who appreciate the finer things. {topic} embodies effortless luxury, precision, and poise.', 'Elevated aesthetics meet unmatched craftsmanship with {topic}. Discover a new standard of living.', 'Subtle yet striking. {topic} is an experience crafted for the discerning eye.'],
				Long: ['True luxury lies in the details that most overlook. With {topic}, every contour, texture, and nuance speaks of refined distinction. It is not merely an aesthetic—it is an understated statement of ambition, poise, and perfection.']
			},
			Witty: {
				Short: ['Plot twist: {topic} was the answer all along.', 'I didn\'t choose {topic}, {topic} chose me.', 'Less talk, more {topic}.'],
				Medium: ['Not me acting surprised that {topic} solved 90% of my problems. Life really has its funny little hacks.', 'My hobby? Finding {topic} in literally everything. Honestly, it\'s a talent at this point.', 'I have 99 problems but {topic} definitely ain\'t one.'],
				Long: ['They told me to act normal, but honestly, where\'s the fun in that? {topic} just hits differently when you stop overthinking and start enjoying the chaos. If anyone asks, I\'m fully booked doing important things.']
			},
			Emotional: {
				Short: ['Grateful for {topic} and the peace it brings.', 'Holding onto moments like {topic}.', 'From the heart: {topic}.'],
				Medium: ['Sometimes you need to slow down and cherish the little things. {topic} brought a wave of warmth to my heart today.', 'Behind every picture is a feeling that words can barely capture. {topic} means more to me than I can ever express.', 'A gentle reminder to pause, breathe, and appreciate {topic}. Life is made of these quiet, beautiful chapters.'],
				Long: ['Some moments stay etched in your memory forever. {topic} has been a reminder of how far we\'ve come and how precious this journey really is. Cherish the people and passions that ground you—everything else is just background noise.']
			}
		},
		Hinglish: {
			Casual: {
				Short: ['Just {topic}. Aaj ka vibe sorted hai boss! 🔥', '{topic} energy all day long. Aur kya chahiye!', 'Current mood: sirf aur sirf {topic}. ✨'],
				Medium: ['Yaar, can we take a moment for {topic}? Honestly, aaj iski bohot zaroorat thi. What do you think guys?', '{topic} ke bina feed adhoori lag rahi thi! Choti choti cheezein hi din bana deti hain.', 'Ek chota sa {topic} post aap sabke feed ke liye. Hope aapka din bhi mast chal raha ho!'],
				Long: ['Chalo thodi baat karte hain {topic} ke baare mein. Honestly, isne mera perspective hi badal diya hai. Kuch baatein shabdo mein bayaan nahi hoti, bas feel ki jaati hain. Aapka ispe kya khayal hai? Comment karke batao!']
			},
			Professional: {
				Short: ['Introducing {topic}. Har detail mein excellence.', '{topic} - Quality you can trust anytime.', 'Elevate your growth with {topic}.'],
				Medium: ['We are super proud to present {topic}. Hamari team ne ispe din-raat mehnat ki hai taaki aapko best value mile.', 'Exploring the real impact of {topic}. Market evolve ho raha hai, aur aage rehna sabse important hai.'],
				Long: ['We are excited to announce our latest milestone regarding {topic}. Industry ki core needs ko dhyan mein rakh kar humne ye prepare kiya hai. Innovation aur excellence hamari first priority hai.']
			},
			Funny: {
				Short: ['{topic} kyunki adulting bohot mushkil hai bhai.', 'Me 🤝 {topic}. Best duo ever.', 'Ek aur meeting se bach kar maine {topic} post kiya.'],
				Medium: ['Log kehte hain paise se khushi nahi khareedi jaati, par {topic} toh mil hi jaata hai na! Almost same thing.', 'Wallet ro raha hai par dil bohot khush hai! {topic} lena zaroori tha, judge mat karna please.'],
				Long: ['Meri tragedy suno: maine socha bas ek baar dekhunga aur aakhir mein {topic} pe sab kuch vaar diya! Snack bhejo koi please, par pehle mere is decision ko validate karo!']
			},
			Inspiring: {
				Short: ['Aapki limit sirf aap ho. Embrace {topic}.', '{topic} ke sath chote kadam hi badi safalta laate hain.', 'Khud pe vishwas rakho aur {topic} ko aage badhao.'],
				Medium: ['Har bada sapna ek sapne dekhne wale se shuru hota hai. Jab baat {topic} ki ho, toh rukna kaisa! Roz mehnat karo aur aage badho.', 'Success perfection mein nahi, progress mein hai. {topic} mein apna 100% lagao aur dekho jaadu.'],
				Long: ['Growth kabhi aasan nahi hoti. Himmat aur patience chahiye jab koi dekh na raha ho. {topic} ne sikhaya hai ki har challenge hume stronger banata hai. Apne safar pe bharosa rakho!']
			},
			Luxury: {
				Short: ['The art of {topic}. Timeless class.', 'Redefining elegance with {topic}.', 'Pure luxury, only {topic}.'],
				Medium: ['Khaas unke liye jo details ko samajhte hain. {topic} brings pure sophistication and elegance to life.', '{topic} ke sath aesthetic aur craftsmanship ka perfect combo. Experience pure quality.'],
				Long: ['Asli luxury details mein hoti hai. {topic} ka har aspect ek alag hi standard set karta hai. Ye sirf ek post nahi, ek lifestyle statement hai.']
			},
			Witty: {
				Short: ['Plot twist: {topic} hi asli solution tha.', 'Maine {topic} nahi chuna, usne mujhe chuna.', 'Baatein kam, {topic} zyada.'],
				Medium: ['Maine pretend kiya ki main shocked hoon, par {topic} ne sach mein mera problem solve kar diya! Life ke bhi alag maze hain.', 'Mera naya hobby: har cheez mein {topic} dhoondna! Honestly ye bhi ek talent hai.'],
				Long: ['Unhone kaha normal bano, par usme maza kahan? {topic} alag hi level pe hit karta hai jab overthinking band kar do. Kuch poochhna mat, main busy hoon!']
			},
			Emotional: {
				Short: ['Grateful for {topic} aur iska peace. ❤️', 'Aise moments ko dil se lagana chahiye: {topic}.', 'Seedha dil se: {topic}.'],
				Medium: ['Kabhi kabhi thoda ruk kar choti khushiyon ko enjoy karna chahiye. {topic} ne aaj dil ko bohot sukoon diya.', 'Har tasveer ke peeche ek feeling hoti hai jo shabdon mein bayan nahi ho sakti. {topic} mere liye bohot khaas hai.'],
				Long: ['Kuch lamhe hamesha ke liye dil mein bas jaate hain. {topic} ne yaad dilaya ki safar kitna khoobsurat hai. Apne apno ki kadar karo, baaki sab bas temporary hai.']
			}
		},
		Hindi: {
			Casual: {
				Short: ['बस {topic} और आज का दिन बेहतरीन! ✨', '{topic} की एनर्जी ही कुछ अलग है।', 'आज का मूड: सिर्फ {topic}।'],
				Medium: ['{topic} ने आज मन खुश कर दिया! कभी-कभी छोटी-छोटी बातें ही जीवन में सबसे बड़ी खुशी देती हैं। आप क्या सोचते हैं?', 'क्या बात है! {topic} को देखकर मन तरोताजा हो गया। आशा है आप सभी का दिन भी बहुत अच्छा बीत रहा होगा।'],
				Long: ['जीवन की असली खूबसूरती इन्हीं छोटे-छोटे पलों में छुपी होती है। {topic} ने आज मुझे याद दिलाया कि खुद के लिए थोड़ा वक्त निकालना कितना जरूरी है। अपने सपनों पर भरोसा रखें और आगे बढ़ते रहें।']
			},
			Professional: {
				Short: ['प्रस्तुत है {topic}। हर विवरण में उत्कृष्टता।', '{topic} - गुणवत्ता जिस पर आप विश्वास कर सकते हैं।', 'अपने अनुभव को {topic} के साथ नया स्तर दें।'],
				Medium: ['हमें {topic} साझा करते हुए गर्व महसूस हो रहा है। हमारी टीम ने सर्वोत्तम मूल्य प्रदान करने के लिए निरंतर प्रयास किया है।', 'उद्योग के बदलते मानकों के साथ {topic} आपको हमेशा एक कदम आगे रखता है।'],
				Long: ['हम आधिकारिक तौर पर {topic} से जुड़ी नई पहल की घोषणा करते हुए उत्साहित हैं। बाजार की आवश्यकताओं को ध्यान में रखते हुए हमने यह समाधान तैयार किया है। नवाचार और गुणवत्ता हमारी प्राथमिकता है।']
			},
			Funny: {
				Short: ['{topic} क्योंकि समझदार बनना बहुत कठिन काम है। 😂', 'मैं और {topic} - सबसे पक्की जोड़ी।', 'एक और मीटिंग से बचकर {topic} पोस्ट करने का सुकून।'],
				Medium: ['लोग कहते हैं पैसों से खुशियां नहीं खरीदी जा सकतीं, पर {topic} तो मिल ही जाता है! बात तो लगभग एक ही है।', 'बटुआ खाली हो गया पर दिल बहुत खुश है! {topic} लेना बेहद जरूरी था, कोई जज मत करना कृपया।'],
				Long: ['मेरी दास्तान सुनो: सोचा था बस देखूंगा, पर {topic} के चक्कर में सब कुछ लुटा दिया! कोई स्नैक्स भेज दो और मेरे इस फैसले का समर्थन करो!']
			},
			Inspiring: {
				Short: ['आपकी सीमा सिर्फ आप हैं। {topic} को अपनाएं।', '{topic} के साथ छोटे कदम ही बड़ी मंजिल तक ले जाते हैं।', 'खुद पर विश्वास रखें, {topic} का जादू देखें।'],
				Medium: ['हर बड़ा सपना एक सपने देखने वाले से शुरू होता है। जब बात {topic} की हो, तो पीछे मत हटिए। रोज मेहनत कीजिए और आगे बढ़िए।', 'सफलता केवल प्रगति में है। {topic} में अपनी लगन लगाइए और बदलाव का अनुभव कीजिए।'],
				Long: ['सफलता कभी संयोग से नहीं मिलती। इसके लिए धैर्य और निरंतर प्रयास चाहिए। {topic} ने सिखाया है कि हर चुनौती हमें और मजबूत बनाती है। अपनी यात्रा पर विश्वास रखें!']
			},
			Luxury: {
				Short: ['{topic} की कला - शाश्वत भव्यता और अंदाज।', '{topic} के साथ परिष्कार की नई परिभाषा।', 'अद्वितीय सुंदरता और शान: {topic}।'],
				Medium: ['उनके लिए जो बारीकियों की कद्र करते हैं। {topic} सहज भव्यता और बेमिसाल आकर्षण का प्रतीक है।', '{topic} के साथ उच्च सौंदर्य और बेहतरीन शिल्प का अनुभव करें।'],
				Long: ['असली शान उन बारीकियों में होती है जिन्हें अधिकतर लोग नजरअंदाज कर देते हैं। {topic} का हर पहलू विशिष्टता की कहानी कहता है। यह केवल दिखावा नहीं, एक शानदार जीवनशैली है।']
			},
			Witty: {
				Short: ['ટ્વિસ્ટ: {topic} ही हमेशा से सही जवाब था।', 'मैंने {topic} को नहीं चुना, उसने मुझे चुना।', 'बातें कम, {topic} ज्यादा।'],
				Medium: ['मैं तो ऐसा दिखावा कर रहा हूँ जैसे हैरान हूँ, पर सच तो यह है कि {topic} ने मेरी सारी समस्याएं हल कर दीं!', 'मेरी नई हॉबी: हर बात में {topic} ढूंढ लेना। वाकई यह भी एक कला है।'],
				Long: ['सबने कहा सामान्य बनो, पर उसमें क्या मजा? {topic} तब ज्यादा अच्छा लगता है जब आप ज्यादा सोचना बंद करके जिंदगी का आनंद लेते हैं।']
			},
			Emotional: {
				Short: ['{topic} और उससे मिलने वाले सुकून के लिए आभारी। ❤️', '{topic} जैसे पलों को दिल में संजोना चाहिए।', 'सीधे दिल से: {topic}।'],
				Medium: ['कभी-कभी थोड़ा ठहरकर जिंदगी की खूबसूरती को महसूस करना चाहिए। {topic} ने आज दिल को बहुत सुकून दिया।', 'हर तस्वीर के पीछे एक जज्बात होता है जिसे शब्द बयां नहीं कर सकते। {topic} मेरे दिल के बहुत करीब है।'],
				Long: ['कुछ लम्हे हमेशा के लिए यादों में बस जाते हैं। {topic} ने याद दिलाया कि हमारा यह सफर कितना अनमोल है। अपनों का साथ और अपनी खुशियों की कद्र करें।']
			}
		},
		Gujarati: {
			Casual: {
				Short: ['બસ {topic} અને આજનો દિવસ સુધરી ગયો! ✨', '{topic} ની વાઇબ્સ જ કંઈક અનોખી છે.', 'આજનું મૂડ: માત્ર {topic}।'],
				Medium: ['{topic} ની મજા જ કંઈક અલગ છે! જીવનમાં આવી નાની નાની ખુશીઓ જ સૌથી વધુ મહત્વ ધરાવે છે. તમારો શું વિચાર છે?', '{topic} સાથે આજનો દિવસ એકદમ ખાસ બની ગયો. જીવનની સુંદરતા માણતા રહો અને ખુશ રહો!'],
				Long: ['જ્યારે તમે મનપસંદ બાબતો સાથે સમય વિતાવો છો ત્યારે દરેક ક્ષણ યાદગાર બની જાય છે. {topic} એ આજે મને અહેસાસ કરાવ્યો કે જીવનને હકારાત્મકતાથી જીવવું કેટલું જરૂરી છે. આગળ વધતા રહો અને ખુશીઓ વહેંચતા રહો.']
			},
			Professional: {
				Short: ['રજૂ કરીએ છીએ {topic}। શ્રેષ્ઠતા અને ગુણવત્તા.', '{topic} - વિશ્વાસપાત્ર ગુણવત્તા જે તમને આગળ રાખે.', '{topic} સાથે તમારા અનુભવને નવો આયામ આપો.'],
				Medium: ['અમે {topic} શેર કરતાં ગર્વ અનુભવીએ છીએ. અમારી ટીમે ઉત્કૃષ્ટ પરિણામો આપવા માટે સતત મહેનત કરી છે.', 'ઉદ્યોગના નવા પ્રવાહો સાથે {topic} તમને હરહંમેશ આગળ રાખે છે.'],
				Long: ['અમે {topic} અંગેની અમારી નવી પહેલની જાહેરાત કરતાં અત્યંત આનંદ અનુભવીએ છીએ. ગ્રાહકોની જરૂરિયાતોને પ્રાથમિકતા આપીને અમે આ સોલ્યુશન તૈયાર કર્યું છે. શ્રેષ્ઠતા અમારી કટિબદ્ધતા છે.']
			},
			Funny: {
				Short: ['{topic} કારણ કે જવાબદારીઓ બહુ ભારે પડે છે! 😂', 'હું અને {topic} - અડીખમ જોડી.', 'મીટિંગમાંથી બચીને {topic} પોસ્ટ કરવાનો આનંદ જ અલગ છે.'],
				Medium: ['લોકો કહે છે પૈસાથી ખુશી નથી મળતી, પણ {topic} તો મળી જ જાય ને! બંને એક જ વાત છે.', 'ખિસ્સું ખાલી થયું પણ દિલ એકદમ રાજી! {topic} લેવું જરૂરી હતું, કોઈ જજ ના કરતા હોં!'],
				Long: ['મારી વાત સાંભળો: વિચાર્યું હતું કે ખાલી જોઈશ, પણ {topic} ના મોહમાં બધું લૂંટાવી દીધું! કોઈ નાસ્તો મોકલો અને મારા આ નિર્ણયને વધાવો!']
			},
			Inspiring: {
				Short: ['તમારી કોઈ મર્યાદા નથી. {topic} ને અપનાવો.', '{topic} સાથે લીધેલું નાનું ડગલું પણ મોટી સફળતા લાવે છે.', 'પોતાના પર વિશ્વાસ રાખો, {topic} સાથે આગળ વધો.'],
				Medium: ['દરેક મોટું સ્વપ્ન એક નાની શરૂઆતથી થાય છે. જ્યારે વાત {topic} ની હોય, તો ક્યારેય હાર ના માનો. રોજ મહેનત કરો અને સપના સાકાર કરો.', 'સફળતા માત્ર પરિણામમાં નહીં, સતત પ્રયત્નોમાં છે. {topic} માં તમારું શ્રેષ્ઠ યોગદાન આપો.'],
				Long: ['વિકાસ ક્યારેય અચાનક નથી થતો. એના માટે ધીરજ અને હિંમત જોઈએ. {topic} એ શીખવ્યું છે કે દરેક પડકાર આપણને વધુ મજબૂત બનાવે છે. તમારી સફર પર ભરોસો રાખો!']
			},
			Luxury: {
				Short: ['{topic} ની ભવ્યતા અને કાલાતીત અંદાજ.', '{topic} સાથે અનોખી શોભા અને લક્ઝરી.', 'શ્રેષ્ઠતા અને શૈલીનું ઉત્તમ ઉદાહરણ: {topic}।'],
				Medium: ['જેઓ બારીકીઓની કદર કરે છે તેમના માટે ખાસ. {topic} ભવ્યતા અને પરફેક્શનનું પ્રતીક છે.', '{topic} સાથે ક્લાસ અને પ્રીમિયમ અનુભવ મેળવો. દરેક ક્ષણ ખાસ બનાવો.'],
				Long: ['સાચી ભવ્યતા એ વિગતોમાં છુપાયેલી હોય છે જેને મોટાભાગના લોકો ચૂકી જાય છે. {topic} નું દરેક પાસું ઉત્કૃષ્ટ શૈલીનું પ્રમાણ છે. આ માત્ર લુક નથી, એક વૈભવી જીવનશૈલી છે.']
			},
			Witty: {
				Short: ['ટ્વિસ્ટ: {topic} જ હંમેશા સાચો જવાબ હતો!', 'મેં {topic} ને નથી પસંદ કર્યું, એણે મને પસંદ કર્યો.', 'વાતો ઓછી, {topic} વધારે.'],
				Medium: ['હું આશ્ચર્ય પામવાનો ડોળ કરું છું, પણ સાચે જ {topic} એ મારી બધી ઉપાધિ હલ કરી દીધી! જિંદગીની પણ મજા છે.', 'મારો નવો શોખ: દરેક બાબતમાં {topic} શોધી કાઢવું! ખરેખર આ પણ એક કળા છે હોં!'],
				Long: ['બધા કહે છે સીધા સાદા રહો, પણ એમાં શું મજા? {topic} ત્યારે જ વધારે મજા આપે જ્યારે તમે વધારે વિચારવાનું બંધ કરીને જિંદગીની મોજ માણો.']
			},
			Emotional: {
				Short: ['{topic} અને તેનાથી મળતા શાંતિના અહેસાસ માટે આભાર. ❤️', '{topic} જેવી પળોને દિલમાં કંડારી લેવી જોઈએ.', 'હૃદયપૂર્વક: {topic}।'],
				Medium: ['ક્યારેક થોડું થંભીને જિંદગીની નાની ખુશીઓને માણવી જોઈએ. {topic} એ આજે હૃદયને અનહદ સુખ આપ્યું.', 'દરેક ફોટો પાછળ એક લાગણી હોય છે જેને શબ્દોમાં નથી વર્ણવી શકાતી. {topic} મારા દિલની બહુ નજીક છે.'],
				Long: ['કેટલીક ક્ષણો કાયમ માટે સ્મૃતિઓમાં સચવાઈ જાય છે. {topic} એ યાદ અપાવ્યું કે આપણી આ યાત્રા કેટલી સુંદર છે. પોતાના માણસોની કદર કરો, બાકી બધું તો ચાલ્યા કરશે.']
			}
		}
	};

	const TONE_EMOJIS = {
		Casual: ['😊', '🥰', '✌️', '✨', '💛', '🌸'],
		Professional: ['📈', '💼', '🚀', '📊', '🤝', '🎯'],
		Funny: ['😂', '💀', '😭', '🤡', '🤷‍♂️', '🤣'],
		Inspiring: ['🌟', '✨', '💪', '🚀', '🔥', '🧗'],
		Luxury: ['💎', '🥂', '✨', '⚜️', '🖤', '👑'],
		Witty: ['😏', '🧠', '💡', '💅', '👀', '⚡'],
		Emotional: ['❤️', '🥺', '💭', '✨', '🤍', '🕊️']
	};

	const CTAS = {
		English: [
			'What are your thoughts? Let me know below!',
			'Drop a comment if you agree!',
			'Tag someone who needs to see this.',
			'Save this post for later!',
			'Click the link in our bio to learn more.'
		],
		Hinglish: [
			'Aapka kya opinion hai? Niche comment karke batao!',
			'Agree karte ho toh drop a comment!',
			'Tag someone who definitely needs to see this.',
			'Save this post for later!',
			'Bio mein link hai, check it out!'
		],
		Hindi: [
			'आपकी क्या राय है? नीचे कमेंट में जरूर बताएं!',
			'अगर आप सहमत हैं तो कमेंट करें!',
			'जिसको इसकी जरूरत है उसे टैग करें।',
			'इस पोस्ट को बाद के लिए सेव कर लें!',
			'अधिक जानने के लिए बायो में दिए लिंक पर क्लिक करें।'
		],
		Gujarati: [
			'તમારો શું વિચાર છે? નીચે કમેન્ટમાં જરૂર જણાવો!',
			'જો તમે સહમત હોવ તો કમેન્ટ કરો!',
			'જેને આ જોવું જોઈએ તેને ટેગ કરો.',
			'આ પોસ્ટ પછી માટે સેવ કરી લો!',
			'વધુ જાણવા માટે બાયોમાં આપેલી લિંક તપાસો.'
		]
	};

	function generateCaptions(params) {
		const lang = params.language || 'English';
		const langTemplates = TEMPLATES[lang] || TEMPLATES.English;
		const toneTemplates = langTemplates[params.tone] || langTemplates.Casual;
		const templates = toneTemplates[params.length] || toneTemplates.Short;
		const results = [];
		const emojis = TONE_EMOJIS[params.tone] || TONE_EMOJIS.Casual;
		const ctaList = CTAS[lang] || CTAS.English;

		for (let i = 0; i < 3; i++) {
			let text = templates[i % templates.length].replace(/{topic}/g, params.topic);
			if (params.includeEmojis) {
				const e1 = emojis[Math.floor(Math.random() * emojis.length)];
				const e2 = emojis[Math.floor(Math.random() * emojis.length)];
				text = text + ' ' + e1 + (i % 2 === 0 ? '' : ' ' + e2);
			}
			if (params.includeCta) {
				text = text + '\n\n👇 ' + ctaList[Math.floor(Math.random() * ctaList.length)];
			}
			if (params.hashtagCount > 0) {
				const words = params.topic.split(' ').filter(function (w) {
					return w.length > 3;
				}).map(function (w) {
					return w.replace(/[^a-zA-Z0-9\u0900-\u097F\u0A80-\u0AFF]/g, '').toLowerCase();
				});
				const baseTags = ['instagram', 'content', 'explore', 'viral', 'lifestyle', 'reels', 'trending', 'creator'];
				const tagsToUse = [];
				for (let j = 0; j < params.hashtagCount; j++) {
					tagsToUse.push(j < words.length && words[j] ? '#' + words[j] : '#' + baseTags[j % baseTags.length]);
				}
				text = text + '\n\n' + tagsToUse.join(' ');
			}
			results.push(text);
		}
		return results;
	}

	let imageDataUrl = '';

	function copyText(text, button) {
		navigator.clipboard.writeText(text).then(function () {
			button.classList.add('is-copied');
			const label = button.querySelector('span');
			if (label) {
				label.textContent = 'Copied';
			}
			setTimeout(function () {
				button.classList.remove('is-copied');
				if (label) {
					label.textContent = 'Copy caption';
				}
			}, 1600);
		});
	}

	// Character counter & Button active state
	const topicInput = root.querySelector('[data-field="topic"]');
	const charCountEl = root.querySelector('[data-char-count]');
	const errorEl = root.querySelector('[data-error]');
	const generateBtn = root.querySelector('[data-generate]');
	let hasGenerated = false;

	function updateBtnState() {
		const hasText = topicInput && topicInput.value.trim().length > 0;
		if (generateBtn) {
			if (hasText || hasGenerated) {
				generateBtn.classList.add('is-ready');
			} else {
				generateBtn.classList.remove('is-ready');
			}
			if (hasGenerated) {
				generateBtn.classList.add('has-generated');
			}
		}
	}

	function clearError() {
		if (errorEl) {
			errorEl.textContent = '';
			errorEl.classList.remove('is-visible');
		}
	}

	if (topicInput && charCountEl) {
		topicInput.addEventListener('input', function () {
			charCountEl.textContent = String(this.value.length);
			clearError();
			updateBtnState();
		});
	}

	// Suggestion chips
	root.querySelectorAll('[data-chip]').forEach(function (chip) {
		chip.addEventListener('click', function () {
			if (topicInput) {
				topicInput.value = this.getAttribute('data-chip');
				if (charCountEl) {
					charCountEl.textContent = String(topicInput.value.length);
				}
				clearError();
				updateBtnState();
				topicInput.focus();
			}
		});
	});

	updateBtnState();

	// Tone pills
	const toneBtns = root.querySelectorAll('[data-tone]');
	const toneField = root.querySelector('[data-field="tone"]');
	toneBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			toneBtns.forEach(function (b) {
				b.classList.remove('is-active');
				b.setAttribute('aria-checked', 'false');
			});
			this.classList.add('is-active');
			this.setAttribute('aria-checked', 'true');
			if (toneField) {
				toneField.value = this.getAttribute('data-tone');
			}
		});
	});

	// Language segmented
	const langBtns = root.querySelectorAll('[data-lang]');
	const langField = root.querySelector('[data-field="language"]');
	langBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			langBtns.forEach(function (b) {
				b.classList.remove('is-active');
				b.setAttribute('aria-checked', 'false');
			});
			this.classList.add('is-active');
			this.setAttribute('aria-checked', 'true');
			if (langField) {
				langField.value = this.getAttribute('data-lang');
			}
		});
	});

	// Length segmented
	const lengthBtns = root.querySelectorAll('[data-length]');
	const lengthField = root.querySelector('[data-field="length"]');
	lengthBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			lengthBtns.forEach(function (b) {
				b.classList.remove('is-active');
				b.setAttribute('aria-checked', 'false');
			});
			this.classList.add('is-active');
			this.setAttribute('aria-checked', 'true');
			if (lengthField) {
				lengthField.value = this.getAttribute('data-length');
			}
		});
	});

	// Hashtags segmented
	const hashtagsBtns = root.querySelectorAll('[data-hashtags]');
	const hashtagsField = root.querySelector('[data-field="hashtags"]');
	hashtagsBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			hashtagsBtns.forEach(function (b) {
				b.classList.remove('is-active');
				b.setAttribute('aria-checked', 'false');
			});
			this.classList.add('is-active');
			this.setAttribute('aria-checked', 'true');
			if (hashtagsField) {
				hashtagsField.value = this.getAttribute('data-hashtags');
			}
		});
	});

	// Toggle switches
	root.querySelectorAll('[data-toggle]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			this.classList.toggle('is-on');
			this.setAttribute('aria-checked', this.classList.contains('is-on') ? 'true' : 'false');
		});
	});

	// Image upload
	const imageInput = root.querySelector('[data-field="image"]');
	const pickBtn = root.querySelector('[data-pick-image]');
	const previewWrap = root.querySelector('[data-image-preview]');
	const previewImg = root.querySelector('[data-preview-img]');
	const removeBtn = root.querySelector('[data-remove-image]');

	function setCardFilled(on) {
		const block = pickBtn && pickBtn.closest('.ig-caption-block');
		if (block) {
			block.classList.toggle('is-filled', on);
		}
	}

	function clearImage() {
		if (imageInput) {
			imageInput.value = '';
		}
		if (previewImg) {
			previewImg.removeAttribute('src');
		}
		if (previewWrap) {
			previewWrap.hidden = true;
		}
		setCardFilled(false);
		imageDataUrl = '';
	}

	function compressImage(dataUrl) {
		return new Promise(function (resolve) {
			const img = new Image();
			img.onload = function () {
				const max = 768;
				let w = img.width;
				let h = img.height;
				if (w > max || h > max) {
					const scale = Math.min(max / w, max / h);
					w = Math.round(w * scale);
					h = Math.round(h * scale);
				}
				const canvas = document.createElement('canvas');
				canvas.width = w;
				canvas.height = h;
				const ctx = canvas.getContext('2d');
				ctx.drawImage(img, 0, 0, w, h);
				resolve(canvas.toDataURL('image/jpeg', 0.72));
			};
			img.onerror = function () {
				resolve('');
			};
			img.src = dataUrl;
		});
	}

	function applyImageFile(file) {
		if (!file || !file.type || file.type.indexOf('image/') !== 0) {
			return;
		}
		if (typeof DataTransfer !== 'undefined' && imageInput) {
			const transfer = new DataTransfer();
			transfer.items.add(file);
			imageInput.files = transfer.files;
		}
		setCardFilled(true);
		const reader = new FileReader();
		reader.onload = function (event) {
			if (previewImg) {
				previewImg.src = event.target.result;
			}
			if (previewWrap) {
				previewWrap.hidden = false;
			}
			compressImage(event.target.result).then(function (url) {
				imageDataUrl = url;
			});
		};
		reader.readAsDataURL(file);
	}

	if (pickBtn && imageInput) {
		pickBtn.addEventListener('click', function (event) {
			if (event.target === imageInput) {
				return;
			}
			imageInput.click();
		});
		imageInput.addEventListener('change', function () {
			const file = this.files && this.files[0];
			if (!file) {
				clearImage();
				return;
			}
			applyImageFile(file);
		});
		['dragenter', 'dragover'].forEach(function (name) {
			pickBtn.addEventListener(name, function (event) {
				event.preventDefault();
				event.stopPropagation();
				pickBtn.classList.add('is-drag');
			});
		});
		['dragleave', 'dragend'].forEach(function (name) {
			pickBtn.addEventListener(name, function (event) {
				event.preventDefault();
				pickBtn.classList.remove('is-drag');
			});
		});
		pickBtn.addEventListener('drop', function (event) {
			event.preventDefault();
			event.stopPropagation();
			pickBtn.classList.remove('is-drag');
			const file = event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files[0];
			applyImageFile(file);
		});
	}
	if (removeBtn) {
		removeBtn.addEventListener('click', function (event) {
			event.preventDefault();
			event.stopPropagation();
			clearImage();
		});
	}

	function collectParams() {
		const topicEl = root.querySelector('[data-field="topic"]');
		const toneEl = root.querySelector('[data-field="tone"]');
		const langEl = root.querySelector('[data-field="language"]');
		const lengthEl = root.querySelector('[data-field="length"]');
		const hashtagsEl = root.querySelector('[data-field="hashtags"]');
		const emojiToggle = root.querySelector('[data-toggle="emojis"]');
		const ctaToggle = root.querySelector('[data-toggle="cta"]');

		return {
			topic: topicEl ? topicEl.value.trim() : '',
			tone: toneEl ? toneEl.value : 'Casual',
			language: langEl ? langEl.value : 'English',
			length: lengthEl ? lengthEl.value : 'Short',
			hashtagCount: hashtagsEl ? (parseInt(hashtagsEl.value, 10) || 0) : 2,
			includeEmojis: emojiToggle ? emojiToggle.classList.contains('is-on') : true,
			includeCta: ctaToggle ? ctaToggle.classList.contains('is-on') : true
		};
	}

	function renderCaptions(captions) {
		const output = root.querySelector('[data-output]');
		if (!output) return;
		output.innerHTML = captions.map(function (text, index) {
			return '<article class="ig-caption-result"><p></p><div class="ig-caption-result-bar"><button class="ig-caption-copy" type="button" data-copy="' + index + '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg><span>Copy caption</span></button></div></article>';
		}).join('');
		output.querySelectorAll('.ig-caption-result p').forEach(function (p, i) {
			p.textContent = captions[i];
		});
		output.querySelectorAll('[data-copy]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				copyText(captions[Number(this.getAttribute('data-copy'))], this);
			});
		});
		const resultsEl = root.querySelector('[data-results]');
		if (resultsEl) {
			resultsEl.hidden = false;
			resultsEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
		}
		hasGenerated = true;
		updateBtnState();
	}

	function setLoading(on) {
		const btn = root.querySelector('[data-generate]');
		const label = root.querySelector('[data-generate-label]');
		if (btn) {
			btn.disabled = on;
			btn.classList.toggle('is-loading', on);
		}
		if (label) {
			label.textContent = on ? 'GENERATING…' : 'GENERATE CAPTIONS';
		}
	}

	if (generateBtn) {
		generateBtn.addEventListener('click', function () {
			const errorEl = root.querySelector('[data-error]');
			const params = collectParams();
			if (errorEl) {
				errorEl.textContent = '';
				errorEl.classList.remove('is-visible');
			}
			if (!params.topic) {
				if (errorEl) {
					errorEl.textContent = 'Please describe your post first.';
					errorEl.classList.add('is-visible');
				}
				if (topicInput) {
					topicInput.focus();
				}
				return;
			}

			renderCaptions(generateCaptions(params));
			if (window.bfTrackSuccess) {
				window.bfTrackSuccess('instagram-ai-caption-generator', 'cap_' + params.topic.slice(0, 30));
			}
		});
	}
})();


