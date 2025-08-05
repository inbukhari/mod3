Below the the steps i took
- the first thing was to identify how many states there were, which was mentioned S0, S1 and S2
- Next sterp was to understand the transition of steps. S0 -> S1 -> S2 and then S2 will go back to S0
- third thing i did was to see the remainders from 0 to 100 below is the code that i ran
 for ($i=0; $i<=100; $i++) {
	echo "\r\n". $i%3;
}
- Once confirmed that the values will be either 0, 1 or 2 i mapped the state to the value

