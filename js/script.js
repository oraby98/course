var countDownDate = new Date("Aug 30, 2025 3:43:30").getTime();

var x = setInterval(function () {
  var counter = document.getElementById("counter");
	var now = new Date().getTime();

	var distance = countDownDate - now;

	var days = Math.floor(distance / (1000 * 60 * 60 * 24));
	var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
	var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
	var seconds = Math.floor((distance % (1000 * 60)) / 1000);

	counter.innerHTML =
		days + "d " + hours + "h " + minutes + "m " + seconds + "s ";

	if (distance < 0) {
		clearInterval(x);
		counter.innerHTML = "The registration is closed";
    document.getElementById('form').classList.add('d-none');
    document.getElementById('winner').classList.remove('d-none');
    document.getElementById('winner-table').classList.remove('d-none');
	}
}, 1000);

document.getElementById('winner').addEventListener('click', function() {
  document.querySelector('#winner-table-body').classList.remove('d-none');
});