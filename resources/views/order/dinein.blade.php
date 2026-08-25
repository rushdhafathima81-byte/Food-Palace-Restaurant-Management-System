     
      <h3 class="text-xl font-extrabold mb-5">Dine-In Details</h3>

      <div class="flex flex-col sm:flex-row gap-6 mb-5">
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Number of Guests</label>
          <select
              name="number_of_guests"
              class="appearance-none border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full cursor-pointer"
          >
              <option value="2">2 Guests</option>
              <option value="1">1 Guest</option>
              <option value="3">3 Guests</option>
              <option value="5">5 Guests</option>
              <option value="6">6 Guests</option>
              <option value="7">7 Guests</option>
              <option value="8">8 Guests</option>
              <option value="9">9 Guests</option>
              <option value="10">10 Guests</option>
          </select>
        </div>
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Select Table</label>
          <select
              name="table_number"
              class="appearance-none border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full cursor-pointer"
          >
              <option value="5">Table 5</option>
              <option value="1">Table 1</option>
              <option value="2">Table 2</option>
              <option value="3">Table 3</option>
          </select>
        </div>
      </div>

      <div>
        <label class="text-sm mb-2 block">Special Request</label>
        <textarea
          name="notes"
          placeholder="Type here"
          rows="4"
          class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] w-full resize-y focus:outline-none focus:ring-1 focus:ring-orange-500"></textarea> 
      </div>
   

   