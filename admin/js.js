
document.getElementById('State').addEventListener('change', function() {
    var state = this.value;

    // Replace this with your AJAX request to fetch cities for the selected state
    // For demonstration purposes, I'll assume you have a JavaScript array of cities
    var cities = getCitiesForState(state);

    // Clear existing options
    var citySelect = document.getElementById('City');
    citySelect.innerHTML = '';

    // Add default option
    var defaultOption = document.createElement('option');
    defaultOption.text = 'Select City';
    defaultOption.value = '';
    citySelect.appendChild(defaultOption);

    // Populate city select with fetched cities
    cities.forEach(function(city) {
      var option = document.createElement('option');
      option.text = city;
      option.value = city;
      citySelect.appendChild(option);
    });
  });

  // Function to fetch cities for the selected state
  function getCitiesForState(state) {
    // Replace this with your AJAX request to fetch cities for the selected state
    // For demonstration purposes, I'll return a hardcoded array of cities for each state
    switch (state) {
      case 'Andhra Pradesh':
        return ['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Kadapa', 'Rajahmundry', 'Tirupati', 'Kakinada', 'Anantapur'];
      case 'Arunachal Pradesh':
        return ['Itanagar', 'Naharlagun', 'Tawang', 'Pasighat', 'Bomdila', 'Khonsa', 'Ziro', 'Along', 'Daporijo', 'Tezu'];
      case 'Assam':
        return ['Guwahati', 'Silchar', 'Dibrugarh', 'Jorhat', 'Nagaon', 'Tinsukia', 'Tezpur', 'Bongaigaon', 'Goalpara', 'Dhubri'];
      case 'Bihar':
        return ['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Nalanda', 'Bihar Sharif', 'Darbhanga', 'Aurangabad', 'Sasaram', 'Hajipur'];
      case 'Chhattisgarh':
        return ['Raipur', 'Bhilai', 'Bilaspur', 'Korba', 'Raigarh', 'Durg', 'Rajnandgaon', 'Jagdalpur', 'Ambikapur', 'Chirmiri'];
      case 'Goa':
        return ['Panaji', 'Margao', 'Vasco da Gama', 'Ponda', 'Mapusa', 'Bicholim', 'Curchorem', 'Sanguem', 'Cuncolim', 'Quepem'];
      case 'Gujarat':
        return ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Gandhinagar', 'Bhavnagar', 'Jamnagar', 'Junagadh', 'Anand', 'Navsari'];
      case 'Haryana':
        return ['Faridabad', 'Gurgaon', 'Panipat', 'Ambala', 'Yamunanagar', 'Rohtak', 'Hisar', 'Karnal', 'Sonipat', 'Panchkula'];
      case 'Himachal Pradesh':
        return ['Shimla', 'Mandi', 'Solan', 'Dharamsala', 'Kullu', 'Chamba', 'Una', 'Nahan', 'Hamirpur', 'Bilaspur'];
      case 'Jharkhand':
        return ['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro Steel City', 'Deoghar', 'Phusro', 'Hazaribagh', 'Giridih', 'Ramgarh', 'Medininagar'];
      case 'Karnataka':
        return ['Bangalore', 'Mysore', 'Hubli–Dharwad', 'Mangalore', 'Belgaum', 'Gulbarga', 'Davanagere', 'Bellary', 'Bijapur', 'Shimoga'];
      case 'Kerala':
        return ['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Thrissur', 'Malappuram', 'Kollam', 'Alappuzha', 'Palakkad', 'Kannur', 'Kottayam'];
      case 'Madhya Pradesh':
        return ['Bhopal', 'Indore', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Dewas', 'Satna', 'Ratlam', 'Rewa'];
      case 'Maharashtra':
        return ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane', 'Pimpri-Chinchwad', 'Kalyan-Dombivali', 'Vasai-Virar', 'Aurangabad', 'Navi Mumbai'];
      case 'Manipur':
        return ['Imphal', 'Thoubal', 'Kakching', 'Lilong', 'Mayang Imphal', 'Nambol', 'Khangabok', 'Sugnu', 'Wangjing', 'Heirok'];
      case 'Meghalaya':
        return ['Shillong', 'Tura', 'Jowai', 'Nongstoin', 'Williamnagar', 'Baghmara', 'Nongpoh', 'Resubelpara', 'Mairang', 'Nongpoh'];
      case 'Mizoram':
        return ['Aizawl', 'Lunglei', 'Saiha', 'Champhai', 'Kolasib', 'Serchhip', 'Thenzawl', 'Bairabi', 'Zawlnuam', 'Vairengte'];
      case 'Nagaland':
        return ['Kohima', 'Dimapur', 'Mokokchung', 'Tuensang', 'Wokha', 'Zunheboto', 'Phek', 'Mon', 'Chumukedima', 'Medziphema'];
      case 'Odisha':
        return ['Bhubaneswar', 'Cuttack', 'Rourkela', 'Berhampur', 'Sambalpur', 'Puri', 'Balasore', 'Bhadrak', 'Baripada', 'Jharsuguda'];
      case 'Punjab':
        return ['Ludhiana', 'Amritsar', 'Jalandhar', 'Patiala', 'Bathinda', 'Hoshiarpur', 'Mohali', 'Batala', 'Pathankot', 'Moga'];
      case 'Rajasthan':
        return ['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Ajmer', 'Bikaner', 'Alwar', 'Sikar', 'Pali', 'Ganganagar', 'Bharatpur', 'Bhilwara', 'Churu', 'Kishangarh', 'Barmer'];
      case 'Sikkim':
        return ['Gangtok', 'Namchi', 'Gyalshing', 'Singtam', 'Mangan', 'Jorethang', 'Rangpo', 'Ravangla', 'Soreng', 'Naya Bazar'];
      case 'Tamil Nadu':
        return ['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem', 'Tirunelveli', 'Tiruppur', 'Vellore', 'Thoothukudi', 'Nagercoil'];
      case 'Gujarat':
        return ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Gandhinagar'];
      case 'Maharashtra':
        return ['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane'];
      case 'Telangana':
        return ['Hyderabad', 'Warangal', 'Nizamabad', 'Khammam', 'Karimnagar', 'Ramagundam', 'Mahbubnagar', 'Nalgonda', 'Adilabad', 'Suryapet', 'Miryalaguda', 'Jagtial', 'Nirmal', 'Khammam', 'Sangareddy', 'Kothagudem', 'Bodhan', 'Vikarabad', 'Medak'];
      case 'Tripura':
        return ['Agartala', 'Udaipur', 'Dharmanagar', 'Kailasahar', 'Ambassa', 'Belonia', 'Sonamura', 'Khowai', 'Kumarghat', 'Sabroom', 'Amarpur', 'Khowai'];
      case 'Uttar Pradesh':
        return ['Lucknow', 'Agra', 'Varanasi', 'Kanpur', 'Ghaziabad', 'Meerut', 'Allahabad', 'Bareilly', 'Aligarh', 'Moradabad', 'Saharanpur', 'Gorakhpur', 'Noida', 'Firozabad', 'Jhansi', 'Muzaffarnagar', 'Mathura', 'Budaun', 'Rampur', 'Shahjahanpur'];
      case 'Uttarakhand':
        return ['Dehradun', 'Haridwar', 'Roorkee', 'Haldwani', 'Rudrapur', 'Kashipur', 'Rishikesh', 'Kotdwara', 'Pithoragarh', 'Ramnagar', 'Manglaur', 'Mussoorie'];
      case 'West Bengal':
        return ['Kolkata', 'Howrah', 'Asansol', 'Siliguri', 'Durgapur', 'Bardhaman', 'Malda', 'Baharampur', 'Habra', 'Kharagpur', 'Shantipur', 'Dankuni', 'Dhulian', 'Ranaghat', 'Haldia', 'Raiganj', 'Krishnanagar', 'Nabadwip', 'Midnapore'];
      case 'Andaman and Nicobar Islands':
        return ['Port Blair', 'South Andaman', 'Car Nicobar', 'North And Middle Andaman', 'Little Andaman', 'Nancowry', 'Neil Island', 'Havelock Island', 'Rangat', 'Mayabunder'];
      case 'Chandigarh':
        return ['Chandigarh'];
      case 'Dadra and Nagar Haveli and Daman and Diu':
        return ['Silvassa', 'Daman', 'Diu'];
      case 'Delhi':
        return ['New Delhi', 'North Delhi', 'Noida', 'Gurgaon', 'Faridabad', 'Ghaziabad', 'Greater Noida', 'Meerut', 'Bahadurgarh', 'Ballabhgarh', 'Bhiwani', 'Charkhi Dadri', 'Faridabad', 'Fatehabad', 'Ganaur', 'Gohana', 'Hansi', 'Haryana', 'Hisar', 'Hodal', 'Jhajjar', 'Jind', 'Kaithal', 'Karnal', 'Kurukshetra', 'Ladwa', 'Mahendragarh', 'Mustafabad', 'Narnaul', 'Narwana', 'Palwal', 'Panchkula', 'Panipat', 'Pehowa', 'Rewari', 'Rohtak', 'Safidon', 'Samalkha', 'Sonepat', 'Sirsa', 'Sonipat', 'Taraori', 'Thanesar', 'Tohana', 'Yamunanagar'];
      case 'Lakshadweep':
        return ['Kavaratti', 'Agatti', 'Amini', 'Andrott', 'Bitra', 'Chetlat', 'Kadmath', 'Kalpeni', 'Kilthan'];
      case 'Ladakh':
        return ['Leh', 'Kargil'];
      case 'Puducherry':
        return ['Puducherry', 'Karaikal', 'Mahe', 'Yanam'];
      default:
        return [];
    }
  }

  $(document).ready(function() {
    $("#fadeText").fadeIn(1000); // Fade in the <p> tag when the page loads

    setTimeout(function() {
      $("#fadeText").fadeOut(1000); // Fade out the <p> tag after 5 seconds
    }, 5000);
  });